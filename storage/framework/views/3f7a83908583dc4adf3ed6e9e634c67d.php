<?php $__env->startSection('title', 'Safety Meeting PDF'); ?>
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
                    <?php echo e($Task_data->task_unique_id ?? ''); ?>

                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Basic Details</td>
            </tr>

            <tr>
                <td class="label-cell">Meeting ID</td>
                <td class="value-cell">
                    <?php echo e($MeetingData->meeting_unique_id); ?>

                </td>

                <td class="label-cell">Reporter Name</td>
                <td class="value-cell">
                    <?php echo e(getUsername($MeetingData->reporter_id)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell">
                    <?php echo e(getDesignationname($MeetingData->designation)); ?>

                </td>

                <td class="label-cell">Created Date and Time</td>
                <td class="value-cell">
                    <?php echo e(Displaydatetimeformat($MeetingData->created_date_time)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell"><?php echo e(__('common.company_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getCompanyname($MeetingData->company_id)); ?>

                </td>

                <td class="label-cell"><?php echo e(__('common.loc_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getLocationname($MeetingData->location_id)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell"><?php echo e(__('common.unit_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getUnitname($MeetingData->plant_id)); ?>

                </td>

                <td class="label-cell"><?php echo e(__('common.dept_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getDepartment($MeetingData->department)); ?>

                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Meeting Details</td>
            </tr>

            <tr>
                <td class="label-cell"><?php echo e(__('common.dept_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $MeetingData->department_group)))); ?>

                </td>

                <td class="label-cell">Employee List</td>
                <td class="value-cell">
                    <?php echo e(implode(', ', array_map(fn($id) => getUsername($id), explode(',', $MeetingData->emplist)))); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell"><?php echo e(__('common.start_date')); ?></td>
                <td class="value-cell">
                    <?php echo e(Displaydateformat($MeetingData->sdate)); ?>

                </td>

                <td class="label-cell"><?php echo e(__('common.end_date')); ?></td>
                <td class="value-cell">
                    <?php echo e(Displaydateformat($MeetingData->edate)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell">Start Time</td>
                <td class="value-cell">
                    <?php echo e(Displaytimeformat($MeetingData->meetingstarttime)); ?>

                </td>

                <td class="label-cell">End Time</td>
                <td class="value-cell">
                    <?php echo e(Displaytimeformat($MeetingData->meetingendtime)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell">Meeting Agenda</td>
                <td class="value-cell" colspan="3">
                    <?php echo $MeetingData->meeting_agenda; ?>

                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Task Details</td>
            </tr>

            <tr>
                <td class="label-cell">Assigned By</td>
                <td class="value-cell">
                    <?php echo e(getUsername($taskData->task_reporter_id)); ?>

                </td>

                <td class="label-cell">Assign To</td>
                <td class="value-cell">
                    <?php echo e(getUsername($taskData->assigned_to)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell">Target Date</td>
                <td class="value-cell">
                    <?php echo e(Displaydateformat($taskData->target_date)); ?>

                </td>

                <td class="label-cell">Title</td>
                <td class="value-cell">
                    <?php echo e($taskData->task_title); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell">Task</td>
                <td class="value-cell" colspan="3">
                    <?php echo e($taskData->task_description); ?>

                </td>
            </tr>
        </table>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($actiontaken_log_data->count() > 0): ?>
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">Action Log Details</td>
                </tr>
            </table>
            <table class="info-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width:10%;">S.No</th>
                        <th style="width:40%;">Action Description</th>
                        <th style="width:20%;">Date / Time</th>
                        <th style="width:30%;">Attachments</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $actiontaken_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $matchingFiles = $image->where('fk_task_main_id', $log->ca_log_id);
                            $rowSpan = max(1, $matchingFiles->count());
                        ?>

                        <tr>
                            <td rowspan="<?php echo e($rowSpan); ?>" class="text-center">
                                <?php echo e($index + 1); ?>

                            </td>

                            <td rowspan="<?php echo e($rowSpan); ?>">
                                <?php echo e($log->fk_task_ca_desc); ?>

                            </td>

                            <td rowspan="<?php echo e($rowSpan); ?>">
                                <?php echo e(Displaydateformat($log->fk_task_ca_datetime)); ?>

                            </td>

                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matchingFiles->count() > 0): ?>
                                <?php
                                    $firstFile = $matchingFiles->first();
                                    $ext = strtolower(pathinfo($firstFile->task_file_path, PATHINFO_EXTENSION));
                                ?>
                                <td class="text-center">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                        <img src="<?php echo e(asset('/' . $firstFile->task_file_path)); ?>"
                                            style="max-width:100px; max-height:100px;">
                                    <?php else: ?>
                                        <a href="<?php echo e(asset('/' . $firstFile->task_file_path)); ?>" target="_blank">
                                            View Document
                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            <?php else: ?>
                                <td class="text-center text-muted">
                                    No attachments
                                </td>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tr>

                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $matchingFiles->slice(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <?php
                                $ext = strtolower(pathinfo($file->task_file_path, PATHINFO_EXTENSION));
                            ?>
                            <tr>
                                <td class="text-center">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                        <img src="<?php echo e(asset('/' . $file->task_file_path)); ?>"
                                            style="max-width:100px; max-height:100px;">
                                    <?php else: ?>
                                        <a href="<?php echo e(asset('/' . $file->task_file_path)); ?>" target="_blank">
                                            View Document
                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Approval Log Details</td>
            </tr>
        </table>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approval_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <table class="info-table approval-block">
                <tbody>
                    <tr>
                        <td class="label-cell">Status</td>
                        <td class="value-cell nowrap">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                                <span style="color:#16a34a;font-weight:bold;">Approved</span>
                            <?php else: ?>
                                <span style="color:#dc2626;font-weight:bold;">Rejected</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>

                        <td class="label-cell">Approved / Rejected Date & Time</td>
                        <td class="value-cell nowrap">
                            <?php echo e(Displaydatetimeformat($approval->fk_uh_datetime) ?? '-'); ?>

                        </td>
                    </tr>

                    <tr>
                        <td class="label-cell">Approved / Rejected By</td>
                        <td class="value-cell nowrap">
                            <?php echo e(getUsername($approval->fk_uh_login_id) ?? '-'); ?>

                        </td>

                        <td class="label-cell">CA Completed By</td>
                        <td class="value-cell nowrap">
                            <?php echo e(getUsername($approval->fk_uh_login_id) ?? '-'); ?>

                        </td>
                    </tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 2): ?>
                        <tr>
                            <td class="label-cell">Rejected Reason</td>
                            <td class="value-cell" colspan="3">
                                <?php echo e($approval->fk_uh_app_desc); ?>

                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                        <tr>
                            <td class="label-cell">Approved Reason</td>
                            <td class="value-cell" colspan="3">
                                <?php echo e($approval->fk_uh_app_desc); ?>

                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>


    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\meeting_task\pdf.blade.php ENDPATH**/ ?>