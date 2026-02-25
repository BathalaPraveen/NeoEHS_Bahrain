<?php $__env->startSection('title', 'ATAR PDF'); ?>
<style>
    @page {
        margin-bottom: 80px;
        /* Reserve space for footer */
    }

    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .sub-header {
        background-color: orange;
        color: white;
        text-align: center;
        padding: 6px 0;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .info-table td {
        border: 1px solid black;
        padding: 8px;
        vertical-align: top;
        word-wrap: break-word;
        word-break: break-word;
        white-space: pre-wrap;
    }

    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: left;
    }

    .value-cell {
        width: 25%;
        text-align: left;
    }

    .full-value-cell {
        width: 75%;
        text-align: left;
    }

    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 5px;
    }

    .image-container {
        width: 150px;
        height: 120px;
        border: 1px solid #ddd;
        overflow: hidden;
        display: flex;
        align-items: center !important;
        justify-content: center !important;
    }

    .status-badge {
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: bold;
    }

    .status-approved {
        color: green;
        font-weight: bold;
    }

    .status-rejected {
        color: red;
        font-weight: bold;
    }
</style>
<?php $__env->startSection('pdf'); ?>
    <div style="width:100%;">
        
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    <?php echo e($AtarIncdata->atar_id ?? ''); ?>

                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    Incident Management – Basic Details
                </td>
            </tr>

            <tr>
                <td class="label-cell">ATAR ID</td>
                <td class="value-cell"><?php echo e($AtarIncdata->atar_id); ?></td>
                <td class="label-cell">Reporter Name</td>
                <td class="value-cell">
                    <?php echo e(getUsername($AtarIncdata->atar_reporter_id)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell">Reporter’s Designation</td>
                <td class="value-cell">
                    <?php echo e(getDesignationname($AtarIncdata->atar_reporter_desg_id ?? '-')); ?>

                </td>
                <td class="label-cell">Reported Date & Time</td>
                <td class="value-cell">
                    <?php echo e(Displaydatetimeformat($AtarIncdata->atar_report_datetime)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell"><?php echo e(__('common.company_name')); ?></td>
                <td class="value-cell"><?php echo e(getCompanyname($AtarIncdata->atar_com_id)); ?></td>
                <td class="label-cell"><?php echo e(__('common.loc_name')); ?></td>
                <td class="value-cell"><?php echo e(getLocationname($AtarIncdata->atar_spec_loc_id)); ?></td>
            </tr>

            <tr>
                <td class="label-cell"><?php echo e(__('common.unit_name')); ?></td>
                <td class="value-cell"><?php echo e(getUnitname($AtarIncdata->atar_loc_id)); ?></td>
                <td class="label-cell"><?php echo e(__('common.dept_name')); ?></td>
                <td class="value-cell"><?php echo e(getDepartment($AtarIncdata->atar_dept_id)); ?></td>
            </tr>

            <tr>
                <td class="label-cell">Item Check</td>
                <td class="value-cell" colspan="3">
                    <?php echo e(strip_tags($AtarIncdata->atar_inc_desc_finding)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell">Finding / Observation</td>
                <td class="value-cell" colspan="3">
                    <?php echo e(strip_tags($AtarIncdata->atar_usee_what_reccom)); ?>

                </td>
            </tr>
        </table>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($esc_log_data->count() > 0): ?>
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">Assign Log Details</td>
                </tr>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $esc_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="label-cell">Assigned By</td>
                        <td class="value-cell">
                            <?php echo e(getUsername($item->fk_atar_hsse_assigner_login_id)); ?>

                        </td>
                        <td class="label-cell">Status</td>
                        <td class="value-cell">
                            <?php
                                $statusLabels = [
                                    3 => 'Accept',
                                    4 => 'Accept',
                                    5 => 'Accept',
                                    9 => 'Close',
                                    2 => 'Irrelevant',
                                ];
                            ?>
                            <?php echo e($statusLabels[$AtarIncdata->atar_app_status] ?? 'N/A'); ?>

                        </td>
                    </tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AtarIncdata->atar_app_status != 2 && $AtarIncdata->atar_app_status != 9): ?>
                        <tr>
                            <td class="label-cell">Department Head</td>
                            <td class="value-cell">
                                <?php echo e(getUsername($item->fk_new_assign_hod_id)); ?>

                            </td>
                            <td class="label-cell">Target Date</td>
                            <td class="value-cell">
                                <?php echo e(Displaydateformat($item->fk_atar_new_target_date)); ?>

                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($actiontaken_log_data->count() > 0): ?>
            <table class="info-table">
    <tr>
        <td colspan="4" class="section-header">
            Action Log Details
        </td>
    </tr>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $actiontaken_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php
            $matchingFiles = $image->where('fk_atar_main_id', $log->ca_log_id);
        ?>

        <tr>
            <td class="label-cell">S.No</td>
            <td class="value-cell"><?php echo e($index + 1); ?></td>

            <td class="label-cell">Date / Time</td>
            <td class="value-cell">
                <?php echo e(Displaydateformat($log->fk_atar_ca_datetime)); ?>

            </td>
        </tr>

        <tr>
            <td class="label-cell">Action Description</td>
            <td class="value-cell" colspan="3">
                <?php echo e($log->fk_atar_ca_desc); ?>

            </td>
        </tr>

        <tr>
            <td class="label-cell">Attachments</td>
            <td class="value-cell" colspan="3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matchingFiles->count() > 0): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $matchingFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $ext = strtolower(pathinfo($file->atar_file_path, PATHINFO_EXTENSION));
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg','jpeg','png','gif','bmp','webp'])): ?>
                            <img src="<?php echo e(asset('/'.$file->atar_file_path)); ?>"
                                 style="max-width:100px;max-height:100px;border:1px solid #ccc;padding:2px;margin-right:5px;margin-bottom:5px;">
                        <?php else: ?>
                            <a href="<?php echo e(asset('/'.$file->atar_file_path)); ?>" target="_blank">
                                View Document
                            </a><br>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php else: ?>
                    -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
        </tr>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</table>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval_log_data->isNotEmpty()): ?>
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">Approval Log Details</td>
                </tr>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approval_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="label-cell">Status</td>
                        <td class="value-cell">
                            <?php echo e($approval->approval_type_id == 3 ? 'Approved' : 'Rejected'); ?>

                        </td>
                        <td class="label-cell">Date & Time</td>
                        <td class="value-cell">
                            <?php echo e(Displaydatetimeformat($approval->fk_uh_datetime)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td class="label-cell">Approved / Rejected By</td>
                        <td class="value-cell">
                            <?php echo e(getUsername($approval->fk_uh_login_id)); ?>

                        </td>
                        <td class="label-cell">CA Assigned To</td>
                        <td class="value-cell">
                            <?php echo e(getUsername($approval->fk_assigner_role_id)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td class="label-cell">Remarks</td>
                        <td class="value-cell" colspan="3">
                            <?php echo e($approval->fk_uh_app_desc); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\incident\atar\inc_atar_pdf.blade.php ENDPATH**/ ?>