<?php $__env->startSection('title', 'Legal Register Car View'); ?>
<?php $__env->startSection('pageurl', admin_url('legal-register/legal-register-car/approval')); ?>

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register </li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Car</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Car View</li>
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
                                            <h5 class="card-title">Legal CAR View</h5>
                                        </div>
                                        <div class="ms-auto">


                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('legal-register/legal-register-car/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                                <div class="p-4 border rounded" style="margin-bottom:15px;">
                                    <div class="row g-3">

                                        <div class="container-bg">
                                            <h5>Legal CAR Information</h5>
                                        </div>

                                        <div class="row g-3" style="margin-top: 15px">
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Legal CAR
                                                    ID</label>
                                                <div><?php echo e($legal_car->auto_id); ?></div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Legal Form Auto
                                                    ID</label>
                                                <div><?php echo e($legal_car->legal_form_auto_id); ?></div>
                                            </div>
                                            
                                              <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Act Name
                                                    </label>
                                                <div><?php echo e(getActname($legal_car->legal_act_name_id)); ?></div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label font-weight-bold">Business
                                                    Unit</label>
                                                <div><?php echo e(getBusinessUnit($legal_car->bu_id)); ?>

                                                </div>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->bu_id == RAPID_RAIL): ?>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Line</label>
                                                    <div><?php echo e(getLineNamebyId($legal_car->line_id)); ?>

                                                    </div>
                                                </div>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Type</label>
                                                    <div><?php echo e(getTypeNamebyId($legal_car->type_id)); ?>

                                                    </div>
                                                </div>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Sub
                                                        Location</label>
                                                    <div>
                                                        <?php echo e(getSubLocationName($legal_car->sub_location_id)); ?>

                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <div class="col-md-4 form-input">
                                                    <label for=""
                                                        class="form-label font-weight-bold">Location</label>
                                                    <div><?php echo e(getLocationName($legal_car->location_id)); ?>

                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Department </label>
                                                <div><?php echo e(getDepartmentname($legal_car->department_id)); ?>

                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Non Conformance
                                                </label>
                                                <div>
                                                    <?php echo e(getNonConformanceName($legal_car->legal_nonConformance_id)); ?>

                                                </div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label for="" class="form-label">Remark</label>
                                                <div><?php echo e($legal_car->legal_remarks); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Issued by</label>
                                                <div><?php echo e(getUsername($legal_car->act_issued_by)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Issue Date</label>
                                                <div><?php echo e(Displaydateformat($legal_car->act_issue_date)); ?>

                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Targeted Date</label>
                                                <div>
                                                    <?php echo e(Displaydateformat($legal_car->legal_targeted_date)); ?>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->legal_car_status != LEGAL_CAR_PENDING): ?>

                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Assign Person Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input mb-3">
                                                <label for="" class="form-label">Status</label>
                                                <p><?php echo e(getAcceptStatus($legal_car->accept_status)); ?></p>

                                            </div>

                                            <div class="row mb-3 <?php echo e($legal_car->accept_status == 1 ? '' : 'd-none'); ?>">
                                                <div class="col-md-4 form-input mb-3">
                                                    <label for="" class="form-label">Assign
                                                        Person</label>
                                                    <p><?php echo e(getUserName($legal_car->pic)); ?></p>

                                                </div>
                                                <div class="col-md-4 form-input mb-3">
                                                    <label for="" class="form-label">Target
                                                        Date</label>
                                                    <p><?php echo e(Displaydateformat($legal_car->pic_targeted_date)); ?></p>
                                                </div>
                                            </div>

                                            <div class="row mb-3 <?php echo e($legal_car->accept_status == 1 ? 'd-none' : ''); ?>">
                                                <div class="row g-3">
                                                    <div class="container-bg"
                                                        style="display: flex; justify-content: space-between; align-items: center;">
                                                        <h5>Uploads</h5>
                                                    </div>
                                                </div>

                                                <div class="row" style="margin-bottom:15px;">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legal_car_evidance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <div class="col-md-3 mb-3 d-flex flex-column">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    style="width: 150px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                                    <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                                        target="_blank">
                                                                        <img src="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                                            alt="Uploaded Image"
                                                                            style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                    </a>

                                                                </div>
                                                            <?php else: ?>
                                                                <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                                    target="_blank"
                                                                    download="<?php echo e($upload->file_original_name); ?>"
                                                                    class="file-link">
                                                                    <?php echo e($upload->file_original_name); ?>

                                                                </a>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label">Remarks</label>
                                                <p><?php echo e($legal_car->remarks); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($status_log) > 0): ?>

                                    <div class="container-bg">
                                        <h5>Approval Log</h5>
                                    </div>
                                    <table class="table table-bordered table-hover table-striped align-middle mb-3">
                                        <thead class="table-primary">
                                            <tr>
                                                <th scope="col">Sno</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action Taken By</th>
                                                <th scope="col">Remarks</th>
                                                <th scope="col">Action Taken At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $i = 1;
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $status_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <tr>
                                                    <td><?php echo e($i); ?></td>
                                                    <td><?php echo DisplayLegalCARStatus($status->legal_car_status); ?></td>
                                                    <td><?php echo e(getusername($status->created_by)); ?></td>
                                                    <td><?php echo e($status->remarks); ?></td>
                                                    <td><?php echo e(displaydateformat($status->created_at)); ?></td>
                                                </tr>
                                                <?php
                                                    $i++;
                                                ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tbody>
                                    </table>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    $legal_car->legal_car_status != LEGAL_CAR_PENDING &&
                                        $legal_car->legal_car_status != LEGAL_CAR_RES_ACTION_PENDING &&
                                        $legal_car->legal_car_status != LEGAL_CAR_IRRELEVENT &&
                                        $legal_car->legal_car_status != LEGAL_CAR_DUPLICATE): ?>
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Responsible Person Action</h5>
                                            </div>

                                            <p><?php echo e($legal_car->res_action == 1 ? 'Accepted' : 'Rejected'); ?></p>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label">Remarks</label>
                                                <p><?php echo e($legal_car->res_action_remarks); ?></p>
                                            </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_PENDING ||
                                        $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED): ?>
                                    <div class="row mb-3">
                                        <div class="row g-3">
                                            <div class="container-bg"
                                                style="display: flex; justify-content: space-between; align-items: center;">
                                                <h5>Uploads</h5>
                                            </div>
                                        </div>

                                        <div class="row fileuploadrow-resAction">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legal_car_resAction; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <div class="col-md-3">
                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                        <div class="fileinput-preview img-thumbnail"
                                                            data-trigger="fileinput"
                                                            style="width: 200px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg'])): ?>
                                                                <img src="<?php echo e(asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name)); ?>"
                                                                    alt="Uploaded Image"
                                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                            <?php else: ?>
                                                                <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name)); ?>"
                                                                    target="_blank"
                                                                    download="<?php echo e($upload->file_original_name); ?>"
                                                                    class="file-link"><?php echo e($upload->file_original_name); ?></a>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    </div>

                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="col-md-12 form-input mb-3">
                                        <label for="" class="form-label require">Remarks</label>
                                        <p><?php echo e($legal_car->res_feedback_remarks); ?></p>
                                    </div>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED): ?>
                                    <input type="hidden" name="id" id="id"
                                        value="<?php echo e(encryptId($legal_car->id)); ?>">
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Final Approval</h5>
                                            </div>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label">Remarks</label>
                                                <p><?php echo e($legal_car->final_remarks); ?></p>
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
    <!--end row-->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\legal_car\view.blade.php ENDPATH**/ ?>