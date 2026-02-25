<?php $__env->startSection('pdf'); ?>
    <div style="width: 100%;">
        
        <table style="width: 100%; padding: 10px; border-collapse: collapse;">
            <tr>
                <td style="padding: 5px 0px; text-align: left; " class="container-bg">
                    Legal CAR Information
                </td>
            </tr>
        </table>

        <table style="width: 100%; border-collapse: collapse; padding: 10px;" class="view-border">
            <?php
                $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                $valueStyle = 'width: 25%; padding: 5px;';
            ?>

            <tr>
                <td style="<?php echo e($labelStyle); ?>">Legal CAR ID</td>
                <td style="<?php echo e($valueStyle); ?>"><?php echo e($legal_car->auto_id); ?></td>
                <td style="<?php echo e($labelStyle); ?>">Legal Form Auto ID</td>
                <td style="<?php echo e($valueStyle); ?>"><?php echo e($legal_car->legal_form_auto_id); ?></td>
            </tr>

            <tr>
                <td style="<?php echo e($labelStyle); ?>">Act Name</td>
                <td colspan="3" style="<?php echo e($valueStyle); ?>"><?php echo e(getActname($legal_car->legal_act_name_id)); ?></td>
            </tr>

            <tr>
                <td style="<?php echo e($labelStyle); ?>">Business Unit</td>
                <td colspan="3" style="<?php echo e($valueStyle); ?>"><?php echo e(getBusinessUnit($legal_car->bu_id)); ?></td>
            </tr>


            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->bu_id == RAPID_RAIL): ?>
                <tr>
                    <td style="<?php echo e($labelStyle); ?>">Line</td>
                    <td style="<?php echo e($valueStyle); ?>"><?php echo e(getLineNamebyId($legal_car->line_id)); ?></td>
                    <td style="<?php echo e($labelStyle); ?>">Type</td>
                    <td style="<?php echo e($valueStyle); ?>"><?php echo e(getTypeNamebyId($legal_car->type_id)); ?></td>
                </tr>
                <tr>
                    <td style="<?php echo e($labelStyle); ?>">Sub Location</td>
                    <td colspan="3" style="<?php echo e($valueStyle); ?>"><?php echo e(getSubLocationName($legal_car->sub_location_id)); ?>

                    </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td style="<?php echo e($labelStyle); ?>">Location</td>
                    <td colspan="3" style="<?php echo e($valueStyle); ?>"><?php echo e(getLocationName($legal_car->location_id)); ?></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <tr>
                <td style="<?php echo e($labelStyle); ?>">Department</td>
                <td style="<?php echo e($valueStyle); ?>"><?php echo e(getDepartmentname($legal_car->department_id)); ?></td>
                <td style="<?php echo e($labelStyle); ?>">Non Conformance</td>
                <td style="<?php echo e($valueStyle); ?>"><?php echo e(getNonConformanceName($legal_car->legal_nonConformance_id)); ?></td>
            </tr>

            <tr>
                <td style="<?php echo e($labelStyle); ?>">Remark</td>
                <td colspan="3" style="<?php echo e($valueStyle); ?>"><?php echo e($legal_car->legal_remarks); ?></td>
            </tr>

            <tr>
                <td style="<?php echo e($labelStyle); ?>">Issued By</td>
                <td style="<?php echo e($valueStyle); ?>"><?php echo e(getUsername($legal_car->act_issued_by)); ?></td>
                <td style="<?php echo e($labelStyle); ?>">Issue Date</td>
                <td style="<?php echo e($valueStyle); ?>"><?php echo e(Displaydateformat($legal_car->act_issue_date)); ?></td>
            </tr>

            <tr>
                <td style="<?php echo e($labelStyle); ?>">Targeted Date</td>
                <td colspan="3" style="<?php echo e($valueStyle); ?>"><?php echo e(Displaydateformat($legal_car->legal_targeted_date)); ?>

                </td>
            </tr>
        </table>


        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->legal_car_status != LEGAL_CAR_PENDING): ?>
            <div class="p-4 border rounded" style="margin-bottom:15px;">
                <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                            Assign Person Information
                        </td>
                    </tr>
                </table>

                <table style="width: 100%; border-collapse: collapse; padding: 10px;" class="view-border mt-3">
                    <?php
                        $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                        $valueStyle = 'width: 25%; padding: 5px;';
                    ?>

                    <tr>
                        <td style="<?php echo e($labelStyle); ?>">Status</td>
                        <td colspan="3" style="<?php echo e($valueStyle); ?>"><?php echo e(getAcceptStatus($legal_car->accept_status)); ?>

                        </td>
                    </tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->accept_status == 1): ?>
                        <tr>
                            <td style="<?php echo e($labelStyle); ?>">Assign Person</td>
                            <td style="<?php echo e($valueStyle); ?>"><?php echo e(getUserName($legal_car->pic)); ?></td>
                        </tr>
                        <tr>
                            <td style="<?php echo e($labelStyle); ?>">Target Date</td>
                            <td style="<?php echo e($valueStyle); ?>"><?php echo e(Displaydateformat($legal_car->pic_targeted_date)); ?></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td style="<?php echo e($labelStyle); ?>">Uploads</td>
                            <td colspan="3" style="<?php echo e($valueStyle); ?>">
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legal_car_evidance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                            <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                target="_blank">
                                                <img src="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                    alt="Uploaded Image" width="100" height="75"
                                                    style="object-fit: cover; border: 1px solid #ccc;">
                                            </a>
                                        <?php else: ?>
                                            <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                target="_blank" download="<?php echo e($upload->file_original_name); ?>"
                                                style="display: block; margin-bottom: 5px;">
                                                <?php echo e($upload->file_original_name); ?>

                                            </a>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <tr>
                        <td style="<?php echo e($labelStyle); ?>">Remarks</td>
                        <td colspan="3" style="<?php echo e($valueStyle); ?>"><?php echo e($legal_car->remarks); ?></td>
                    </tr>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>



        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($status_log) > 0): ?>
            <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                <tr>
                    <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                        Approval Log
                    </td>
                </tr>
            </table>


            <table style="width: 100%; border-collapse: collapse; margin-top: 10px;" class="view-border">
                <thead style="background-color: #cfe2ff; font-weight: bold;">
                    <tr>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Sno</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Status</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Action Taken By</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Remarks</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Action Taken At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $status_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr>
                            <td style="padding: 8px; border: 1px solid #dee2e6;"><?php echo e($i); ?></td>
                            <td style="padding: 8px; border: 1px solid #dee2e6;"><?php echo DisplayLegalCARStatus($status->legal_car_status); ?></td>
                            <td style="padding: 8px; border: 1px solid #dee2e6;"><?php echo e(getUsername($status->created_by)); ?>

                            </td>
                            <td style="padding: 8px; border: 1px solid #dee2e6;"><?php echo e($status->remarks); ?></td>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">
                                <?php echo e(Displaydateformat($status->created_at)); ?></td>
                        </tr>
                        <?php $i++; ?>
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

                <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                            Responsible Person Action
                        </td>
                    </tr>
                </table>


                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;" class="view-border">
                    <?php
                        $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                        $valueStyle = 'width: 75%; padding: 5px;';
                    ?>

                    <tr>
                        <td style="<?php echo e($labelStyle); ?>">Action</td>
                        <td style="<?php echo e($valueStyle); ?>"><?php echo e($legal_car->res_action == 1 ? 'Accepted' : 'Rejected'); ?></td>
                    </tr>
                    <tr>
                        <td style="<?php echo e($labelStyle); ?>">Remarks</td>
                        <td style="<?php echo e($valueStyle); ?>"><?php echo e($legal_car->res_action_remarks); ?></td>
                    </tr>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
            $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_PENDING ||
                $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED): ?>
            <div class="p-4 border rounded" style="margin-bottom:15px;">
                <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                            Uploads
                        </td>
                    </tr>
                </table>

                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;" class="view-border">
                    <?php
                        $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                        $valueStyle = 'width: 75%; padding: 5px;';
                    ?>

                    <tr>
                        <td style="<?php echo e($labelStyle); ?>">Uploaded Files</td>
                        <td style="<?php echo e($valueStyle); ?>">
                            <div class="row">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legal_car_resAction; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <div class="col-md-3 mb-3 d-flex flex-column">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg'])): ?>
                                            <div class="fileinput-preview img-thumbnail"
                                                style="width: auto; height: auto; padding: 5px;">
                                                <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name)); ?>"
                                                    target="_blank">
                                                    <img src="<?php echo e(asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name)); ?>"
                                                        alt="Uploaded Image"
                                                        style="width: 100px; height: auto; float: left; margin-right: 10px; object-fit: contain;">
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name)); ?>"
                                                target="_blank" download="<?php echo e($upload->file_original_name); ?>"
                                                class="file-link">
                                                <?php echo e($upload->file_original_name); ?>

                                            </a>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </td>
                    </tr>


                    <tr>
                        <td style="<?php echo e($labelStyle); ?>">Remarks</td>
                        <td style="<?php echo e($valueStyle); ?>"><?php echo e($legal_car->res_feedback_remarks); ?></td>
                    </tr>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED): ?>
            <input type="hidden" name="id" id="id" value="<?php echo e(encryptId($legal_car->id)); ?>">

            <div class="p-4 border rounded" style="margin-bottom:15px;">

                <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                            Final Approval
                        </td>
                    </tr>
                </table>


                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;" class="view-border">
                    <?php
                        $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                        $valueStyle = 'width: 75%; padding: 5px;';
                    ?>

                    <tr>
                        <td style="<?php echo e($labelStyle); ?>">Remarks</td>
                        <td style="<?php echo e($valueStyle); ?>"><?php echo e($legal_car->final_remarks); ?></td>
                    </tr>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\legal_car\legal_car_single_pdf.blade.php ENDPATH**/ ?>