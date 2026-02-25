<?php $__env->startSection('title', 'Legal Form Approval'); ?>
<?php $__env->startSection('pageurl', admin_url('legal-register/legal-register-act/list')); ?>

<?php $__env->startSection('content'); ?>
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
                            <li class="breadcrumb-item" aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item" aria-current="page">Legal Register Act</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Approval</li>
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
                                            <h5 class="card-title">Legal Register Form Approval</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('legal-register/legal-register-act/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legalregisterform; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $legalregister): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Legal Register Information</h5>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label for="act_form_auto_id" class="form-label">Legal Act Auto
                                                        Id</label>
                                                    <p><?php echo e($legalregister->act_form_auto_id); ?></p>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label for="part" class="form-label">Part</label>
                                                    <p><?php echo e($legalregister->part); ?></p>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label for="section" class="form-label">Section</label>
                                                    <p><?php echo e($legalregister->section); ?></p>
                                                </div>
                                            </div>


                                            <div class="col-md-12">
                                                <div class="form-group form-input">
                                                    <label for="summery_item" class="form-label">Summary Item</label>
                                                    <p><?php echo e($legalregister->summery_item); ?></p>
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="department" class="form-label">Business Unit</label>
                                                <p><?php echo e(getBusinessname($legalregister->main_bu_id)); ?></p>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="department" class="form-label">Business Unit</label>
                                                <p><?php echo e(getBusinessname($legalregister->main_bu_id)); ?></p>
                                            </div>

                                            <?php
                                                $buName = getBusinessname($legalregister->main_bu_id);
                                            ?>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($buName === 'Rapid Rail'): ?>
                                                <div class="col-md-4 mb-3 form-input">
                                                    <label for="department" class="form-label">Line</label>
                                                    <p><?php echo e(getLineNamebyId($legalregister->main_line_id)); ?></p>
                                                </div>
                                            <?php elseif($buName !== 'PMB'): ?>
                                                <div class="col-md-4 mb-3 form-input">
                                                    <label for="department" class="form-label">Location</label>
                                                    <p><?php echo e(getLocationName($legalregister->main_location_id)); ?></p>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="department" class="form-label">Application</label>
                                                <p><?php echo e(getApplicationName($legalregister->department)); ?></p>
                                            </div>


                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Compliance</label>
                                                    <p><?php echo e(DisplayCompliance($legalregister->compliances)); ?></p>
                                                </div>
                                            </div>

                                            <?php
                                                $legalregisterUploads = GetLegalRegisterActUploads($legalregister->id);
                                            ?>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $legalregisterUploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <div class="col-md-3 mb-3 mt-2 d-flex flex-column">
                                                    <a href="<?php echo e(asset('storage/uploads/legal_register/' . $upload->file_name)); ?>"
                                                        target="_blank"
                                                        class="file-link btn btn-primary"><?php echo e($upload->file_original_name); ?></a>

                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legalregister->compliances == 2): ?>
                                                <div class="p-4 border rounded" style="margin-bottom:15px;">
                                                    <div class="row g-3">
                                                        <div class="container-bg">
                                                            <h5>Compliance Details</h5>
                                                        </div>
                                                        <div class="car-container">
                                                            <div class="row">

                                                                <div class="col-md-4 mb-3 form-input">
                                                                    <label for="bu" class="form-label">Business
                                                                        Unit</label>
                                                                    <p><?php echo e(getBusinessname($legalregister->bu)); ?>

                                                                    </p>
                                                                </div>


                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legalregister->bu == 1): ?>
                                                                    <div class="col-md-4 mb-3 form-input">
                                                                        <label for="line_id"
                                                                            class="form-label">Line</label>
                                                                        <p><?php echo e(getLineNamebyId($legalregister->line_id)); ?>

                                                                        </p>
                                                                    </div>

                                                                    <div class="col-md-4 mb-3 form-input">
                                                                        <label for="type_id"
                                                                            class="form-label">Type</label>
                                                                        <p><?php echo e(getTypeNamebyId($legalregister->type_id)); ?>

                                                                        </p>
                                                                    </div>

                                                                    <div class="col-md-4 mb-3 form-input">
                                                                        <label for="sub_location_id" class="form-label">Sub
                                                                            location</label>
                                                                        <p><?php echo e(getSubLocationName($legalregister->sub_location_id)); ?>

                                                                        </p>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <div class="col-md-4 mb-3 form-input">
                                                                        <label for="location"
                                                                            class="form-label">Location</label>
                                                                        <p><?php echo e(getLocationName($legalregister->location_id)); ?>

                                                                        </p>
                                                                    </div>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>



                                                                <div class="col-md-4 mb-3 form-input">
                                                                    <label for="send_to_department"
                                                                        class="form-label">Department</label>
                                                                    <p><?php echo e(getDepartmentName($legalregister->send_to_department)); ?>

                                                                    </p>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label">Non
                                                                            Conformance</label>
                                                                        <p><?php echo e(getNonConformanceName($legalregister->non_conformance)); ?>

                                                                        </p>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label">Remark</label>
                                                                        <p><?php echo e($legalregister->remark); ?></p>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-4 form-input">
                                                                    <label for="issued_by_id" class="form-label">Issued
                                                                        By</label>
                                                                    <p><?php echo e(getusername($legalregister->issued_by_id)); ?>

                                                                    </p>
                                                                </div>

                                                                <div class="col-md-4 form-input">
                                                                    <label for="issue_date" class="form-label">Issue
                                                                        Date</label>
                                                                    <p><?php echo e(Displaydateformat($legalregister->issue_date)); ?>

                                                                    </p>
                                                                </div>

                                                                <div class="col-md-4 form-input">
                                                                    <label for="targeted_date" class="form-label">Trageted
                                                                        Date</label>
                                                                    <p><?php echo e(Displaydateformat($legalregister->targeted_date)); ?>

                                                                    </p>
                                                                </div>
                                                                <div
                                                                    style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:10px;">
                                                                    <h5>Evidence Upload</h5>
                                                                </div>
                                                                <strong>Evidence Upload</strong>
                                                                <div class="row">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legalregisterUploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <div class="col-md-3 mb-3 mt-2 d-flex flex-column">

                                                                            <a href="<?php echo e(asset('storage/uploads/legal_register/' . $upload->file_name)); ?>"
                                                                                target="_blank"
                                                                                class="file-link btn btn-primary"><?php echo e($upload->file_original_name); ?></a>

                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    <div class="col-md-12">
                                                                        <div class="form-group form-input">
                                                                            <label for="remarks"
                                                                                class="form-label">Remarks</label>
                                                                            <p><?php echo e($legalregister->remarks); ?></p>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                <?php
                                    $evaluator_comments = GetLegalApprovalDetails(
                                        $legalregisteracts->id,
                                        LEGAL_EVALUATED_APPROVED,
                                    );
                                    $recomended_comments = GetLegalApprovalDetails(
                                        $legalregisteracts->id,
                                        LEGAL_RECOMMENDED_APPROVED,
                                    );
                                    $final_approver_comments = GetLegalApprovalDetails(
                                        $legalregisteracts->id,
                                        LEGAL_APPROVER_APPROVED,
                                    );
                                ?>


                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($evaluator_comments): ?>
                                    <div class="container">
                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">

                                                <div class="container-bg">
                                                    <h5>Evaluated Action</h5>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Approver
                                                            Name:</label>
                                                        <p><?php echo e(getUsername($evaluator_comments->action_taken_by)); ?></p>
                                                    </div>
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Date:
                                                        </label>
                                                        <p><?php echo e(Displaydateformat($evaluator_comments->created_at)); ?>

                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-12">
                                                        <label class="form-label" for="evaluated_remarks">Evaluated
                                                            Comments:</label>
                                                        <p><?php echo e($evaluator_comments->remarks); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recomended_comments): ?>
                                    <div class="container">
                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">

                                                <div class="container-bg">
                                                    <h5>Legal Recomender Action</h5>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Approver
                                                            Name:</label>
                                                        <p><?php echo e(getUsername($recomended_comments->action_taken_by)); ?>

                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Date:
                                                        </label>
                                                        <p><?php echo e(Displaydateformat($recomended_comments->created_at)); ?>

                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-12">
                                                        <label class="form-label" for="evaluated_remarks">Evaluated
                                                            Comments:</label>
                                                        <p><?php echo e($recomended_comments->remarks); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($final_approver_comments): ?>
                                    <div class="container">
                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">

                                                <div class="container-bg">
                                                    <h5>Legal Approver Action</h5>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Approver
                                                            Name:</label>
                                                        <p><?php echo e(getUsername($final_approver_comments->action_taken_by)); ?>

                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Date:
                                                        </label>
                                                        <p><?php echo e(Displaydateformat($final_approver_comments->created_at)); ?>

                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-12">
                                                        <label class="form-label" for="evaluated_remarks">Evaluated
                                                            Comments:</label>
                                                        <p><?php echo e($final_approver_comments->remarks); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    ($legalregisteracts->act_status == LEGAL_EVALUATED_PENDING ||
                                        $legalregisteracts->act_status == LEGAL_EVALUATED_REJECTED ||
                                        $legalregisteracts->act_status == LEGAL_RECOMMENDED_REJECTED ||
                                        $legalregisteracts->act_status == LEGAL_APPROVER_REJECTED) &&
                                        $type == 'evaluatedapproval'): ?>
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="card-header">
                                                <div class="position-relative">
                                                    <h5 class="card-title">Legal Evaluated Approval</h5>
                                                </div>
                                            </div>
                                            <div class="container">
                                                <form
                                                    action="<?php echo e(admin_url('legal-register/legal-register-act/evaluatedSubmit')); ?>"
                                                    method="POST" id="approval_form">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="id"
                                                        value="<?php echo e(encryptId($legalregisteracts->id)); ?>">
                                                    <div class="row">
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Approver Name:</label>
                                                            <input type="text" class="form-control"
                                                                value="<?php echo e(getUsername(Auth::id())); ?>" readonly />
                                                        </div>
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Date:</label>
                                                            <input type="text" class="form-control"
                                                                value="<?php echo e(todaydatetime()); ?>" readonly />
                                                        </div>
                                                        <div class="col-md-12 m-3 form-input">
                                                            <label for="reason"
                                                                class="form-label require">Reason</label>
                                                            <textarea class="form-control" id="reason" style="resize: none" name="reason" rows="3"></textarea>
                                                        </div>
                                                        <div class="row card-bottom d-flex">
                                                            <div class="col-12 mt-2 mb-3 text-end">
                                                                <button type="submit" data-bs-toggle="tooltip"
                                                                    name="action" value="reject" class="btn reject-btn"
                                                                    title="Reject">Reject</button>

                                                                <button type="submit" name="action" value="approve"
                                                                    class="btn approve-btn" data-bs-toggle="tooltip"
                                                                    title="Approve">Approve</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legalregisteracts->act_status == LEGAL_EVALUATED_APPROVED && $type == 'recomenderapproval'): ?>
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="card-header">
                                                <div class="position-relative">
                                                    <h5 class="card-title">Legal Recomender Approval</h5>
                                                </div>
                                            </div>
                                            <div class="container">
                                                <form
                                                    action="<?php echo e(admin_url('legal-register/legal-register-act/recomendersubmit')); ?>"
                                                    method="POST" id="approval_form">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="id"
                                                        value="<?php echo e(encryptId($legalregisteracts->id)); ?>">
                                                    <div class="row">
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Approver Name:</label>
                                                            <input type="text" class="form-control"
                                                                value="<?php echo e(getUsername(Auth::id())); ?>" readonly />
                                                        </div>
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Date:</label>
                                                            <input type="text" class="form-control"
                                                                value="<?php echo e(todaydatetime()); ?>" readonly />
                                                        </div>
                                                        <div class="col-md-12 m-3 form-input">
                                                            <label for="reason"
                                                                class="form-label require">Reason</label>
                                                            <textarea class="form-control" id="reason" style="resize: none" name="reason" rows="3"></textarea>
                                                        </div>
                                                        <div class="row card-bottom d-flex">
                                                            <div class="col-12 mt-2 mb-3 text-end">
                                                                <button type="submit" data-bs-toggle="tooltip"
                                                                    name="action" value="reject" class="btn reject-btn"
                                                                    title="Reject">Reject</button>

                                                                <button type="submit" name="action" value="approve"
                                                                    class="btn approve-btn" data-bs-toggle="tooltip"
                                                                    title="Approve">Approve</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legalregisteracts->act_status == LEGAL_RECOMMENDED_APPROVED && $type == 'approversubmit'): ?>
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="card-header">
                                                <div class="position-relative">
                                                    <h5 class="card-title">Legal Approver Approval</h5>
                                                </div>
                                            </div>
                                            <div class="container">
                                                <form
                                                    action="<?php echo e(admin_url('legal-register/legal-register-act/approversubmit')); ?>"
                                                    method="POST" id="approval_form">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="id"
                                                        value="<?php echo e(encryptId($legalregisteracts->id)); ?>">
                                                    <div class="row">
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Approver Name:</label>
                                                            <input type="text" class="form-control"
                                                                value="<?php echo e(getUsername(Auth::id())); ?>" readonly />
                                                        </div>
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Date:</label>
                                                            <input type="text" class="form-control"
                                                                value="<?php echo e(todaydatetime()); ?>" readonly />
                                                        </div>
                                                        <div class="col-md-12 m-3 form-input">
                                                            <label for="reason"
                                                                class="form-label require">Reason</label>
                                                            <textarea class="form-control" id="reason" style="resize: none" name="reason" rows="3"></textarea>
                                                        </div>
                                                        <div class="row card-bottom d-flex">
                                                            <div class="col-12 mt-2 mb-3 text-end">
                                                                <button type="submit" data-bs-toggle="tooltip"
                                                                    name="action" value="reject" class="btn reject-btn"
                                                                    title="Reject">Reject</button>

                                                                <button type="submit" name="action" value="approve"
                                                                    class="btn approve-btn" data-bs-toggle="tooltip"
                                                                    title="Approve">Approve</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script>
        $(document).ready(function() {

            $("#approval_form").validate({
                rules: {
                    reason: {
                        required: true
                    },
                },
                messages: {
                    reason: "Please enter Reason.",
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
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    var errors = validator.numberOfInvalids();
                    validator.errorList.forEach(function(error) {
                        console.log("Field: " + error.element.name + ", Error: " + error
                            .message);
                    });
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\legal_register_act\approval.blade.php ENDPATH**/ ?>