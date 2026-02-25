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
                    Safety Meeting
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

                <td class="label-cell">Department</td>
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
                <td class="label-cell">Start Date</td>
                <td class="value-cell">
                    <?php echo e(Displaydateformat($MeetingData->sdate)); ?>

                </td>

                <td class="label-cell">End Date</td>
                <td class="value-cell">
                    <?php echo e(Displaydateformat($MeetingData->edate)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell"><?php echo e(__('common.start_time')); ?></td>
                <td class="value-cell">
                    <?php echo e(Displaytimeformat($MeetingData->meetingstarttime)); ?>

                </td>

                <td class="label-cell"><?php echo e(__('common.end_time')); ?></td>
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
                <td colspan="5" class="section-header">Attendance Details</td>
            </tr>
        </table>
        <table class="info-table acknowledge-table">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Acknowledge Status</th>
                    <th>Attendance Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($attendanceData['data']) && count($attendanceData['data']) > 0): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $attendanceData['data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $ackStatus = $data->acknowledge_status;
                            $ackText = match ($ackStatus) {
                                'Y' => 'Acknowledged',
                                'P' => 'Pending',
                                'N' => 'Rejected',
                                default => '-',
                            };
                            $ackClass = match ($ackStatus) {
                                'Y' => 'badge-success',
                                'P' => 'badge-warning',
                                'N' => 'badge-danger',
                                default => '',
                            };

                            $attStatus = $data->attendance_status;
                            $attText = match ($attStatus) {
                                'Y' => 'Present',
                                'P' => 'Pending',
                                'N' => 'Absent',
                                default => '-',
                            };
                            $attClass = match ($attStatus) {
                                'Y' => 'badge-success',
                                'P' => 'badge-warning',
                                'N' => 'badge-danger',
                                default => '',
                            };
                        ?>

                        <tr>
                            <td class="text-center"><?php echo e($index + 1); ?></td>
                            <td class="text-center"><?php echo e($data->emp_id); ?></td>
                            <td><?php echo e(getUsername($data->login_employee_id)); ?></td>

                            <td class="text-center">
                                <span class="badge <?php echo e($ackClass); ?>">
                                    <?php echo e($ackText); ?>

                                </span>
                            </td>

                            <td class="text-center">
                                <span class="badge <?php echo e($attClass); ?>">
                                    <?php echo e($attText); ?>

                                </span>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No records found.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\safety_meeting\pdf.blade.php ENDPATH**/ ?>