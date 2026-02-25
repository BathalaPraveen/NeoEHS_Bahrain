<?php $__env->startSection('title', 'Manage Incident Reporting PDF'); ?>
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
                    INCIDENT REPORTING - <?php echo e($NotificationDetails->incident_id ?? ''); ?>

                </td>
            </tr>
        </table>
        
        <table class="info-table">
    <tr>
        <td colspan="4" class="section-header">Basic Details</td>
    </tr>

    <tr>
        <td class="label-cell">Event Date</td>
        <td class="value-cell"><?php echo e(Displaydateformat($NotificationDetails->event_date ?? '-')); ?></td>
        <td class="label-cell">Event Time</td>
        <td class="value-cell"><?php echo e(Displaytimeformat($NotificationDetails->event_time ?? '-')); ?></td>
    </tr>

    <tr>
        <td class="label-cell"><?php echo e(__('common.company_name')); ?></td>
        <td class="value-cell"><?php echo e(getCompanyname($NotificationDetails->company_id)); ?></td>
        <td class="label-cell"><?php echo e(__('common.unit_name')); ?></td>
        <td class="value-cell"><?php echo e(getLocationname($NotificationDetails->specific_location_id)); ?></td>
    </tr>

    <tr>
        <td class="label-cell"><?php echo e(__('common.loc_name')); ?></td>
        <td class="value-cell"><?php echo e(getUnitname($NotificationDetails->location_id)); ?></td>
        <td class="label-cell"><?php echo e(__('common.dept_name')); ?></td>
        <td class="value-cell"><?php echo e(getDepartment($NotificationDetails->dept_id)); ?></td>
    </tr>

    <tr>
        <td class="label-cell">Exact Location</td>
        <td class="value-cell" colspan="3">
            <?php echo e($NotificationDetails->exact_location ?? '-'); ?>

        </td>
    </tr>

    <tr>
        <td class="label-cell">Event Related to</td>
        <td class="value-cell" colspan="3">
            <?php echo e(implode(', ', getEventRelate($NotificationDetails->event_related_to_ids))); ?>

        </td>
    </tr>

    <tr>
        <td class="label-cell">Event Type</td>
        <td class="value-cell" colspan="3">
            <?php echo e(implode(', ', getEventType($NotificationDetails->event_type_ids))); ?>

        </td>
    </tr>

    <tr>
        <td class="label-cell">Event Description</td>
        <td class="value-cell" colspan="3">
            <?php echo e($NotificationDetails->event_desc ?? '-'); ?>

        </td>
    </tr>

    <tr>
        <td class="label-cell">Immediate Action Taken</td>
        <td class="value-cell" colspan="3">
            <?php echo e($NotificationDetails->immediate_action_taken ?? '-'); ?>

        </td>
    </tr>

    <!-- ✅ FIXED UPLOADS ROW -->
    <tr>
        <td class="label-cell" style="vertical-align: top;">
            Uploads
        </td>
        <td class="value-cell" colspan="3" style="vertical-align: top;">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Attachments->count() > 0): ?>
                <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $Attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $ext = strtolower($file->file_ext);
                            $isImage = in_array($ext, ['jpg','jpeg','png','gif','bmp','webp']);
                            $isPdf = $ext === 'pdf';
                            $isVideo = in_array($ext, ['mp4','mov','avi','mkv']);
                            $isAudio = in_array($ext, ['mp3','wav','ogg']);
                            $fileUrl = asset('/'.$file->file_path);
                            $filename = $file->file_org_filename ?: 'Document';
                            $fileSize = round($file->file_size / 1024) > 0
                                ? round($file->file_size / 1024).'KB'
                                : '1KB';
                        ?>

                        <div style="width: 120px;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isImage): ?>
                                <a href="<?php echo e($fileUrl); ?>" target="_blank" style="text-decoration: none;">
                                    <div style="border:1px solid #eee; padding:5px; text-align:center;">
                                        <img src="<?php echo e($fileUrl); ?>" style="width:100px;height:100px;object-fit:contain;">
                                        <div style="font-size:12px;">
                                            <?php echo e(Str::limit($filename,15)); ?>

                                        </div>
                                        <small><?php echo e(strtoupper($ext)); ?> (<?php echo e($fileSize); ?>)</small>
                                    </div>
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e($fileUrl); ?>" target="_blank" style="text-decoration:none;color:#333;">
                                    <div style="border:1px solid #eee; padding:10px; text-align:center;">
                                        <div style="font-size:12px;font-weight:bold;">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPdf): ?> PDF
                                            <?php elseif($isVideo): ?> VIDEO
                                            <?php elseif($isAudio): ?> AUDIO
                                            <?php else: ?> FILE
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                        <div style="font-size:12px;">
                                            <?php echo e(Str::limit($filename,15)); ?>

                                        </div>
                                        <small><?php echo e(strtoupper($ext)); ?> (<?php echo e($fileSize); ?>)</small>
                                    </div>
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <span style="color:#999;font-style:italic;">No attachments found</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>
    </tr>
</table>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $EmployeeDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        Person(s) Involved – Employee
                    </td>
                </tr>

                <tr>
                    <td class="label-cell">Employee Name</td>
                    <td class="value-cell"><?php echo e(getUsername($empdata->emp_name ?? '-')); ?></td>
                    <td class="label-cell">Employee ID</td>
                    <td class="value-cell"><?php echo e($empdata->emp_id ?? '-'); ?></td>
                </tr>

                <tr>
                    <td class="label-cell">Designation</td>
                    <td class="value-cell"><?php echo e(getUserdesignation($empdata->job_title ?? '-')); ?></td>
                    <td class="label-cell">Phone Number</td>
                    <td class="value-cell"><?php echo e($empdata->phone ?? '-'); ?></td>
                </tr>
            </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ContractorDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $condata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        Person(s) Involved – Contractor
                    </td>
                </tr>

                <tr>
                    <td class="label-cell">Contractor Name</td>
                    <td class="value-cell"><?php echo e($condata->con_name ?? '-'); ?></td>
                    <td class="label-cell">Designation</td>
                    <td class="value-cell"><?php echo e($condata->job_title ?? '-'); ?></td>
                </tr>

                <tr>
                    <td class="label-cell">Phone Number</td>
                    <td class="value-cell"><?php echo e($condata->phone ?? '-'); ?></td>
                    <td class="label-cell">Remarks</td>
                    <td class="value-cell"><?php echo e($condata->remark ?? '-'); ?></td>
                </tr>
            </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    Equipment(s) Involved Details
                </td>
            </tr>

            <tr>
                <td class="label-cell">Description</td>
                <td class="value-cell" colspan="3">
                    <?php echo e($NotificationDetails->equipment_involved ?? '-'); ?>

                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">External Agencies Details</td>
            </tr>

            <tr>
                <td class="label-cell">Police</td>
                <td class="value-cell">
                    <?php echo e(isset($NotificationDetails->police) ? ($NotificationDetails->police == 'Y' ? 'YES' : 'NO') : '-'); ?>

                </td>
                <td class="label-cell">Case No</td>
                <td class="value-cell"><?php echo e($NotificationDetails->police_case_no ?? '-'); ?></td>
            </tr>

            <tr>
                <td class="label-cell">Hospital</td>
                <td class="value-cell">
                    <?php echo e(isset($NotificationDetails->hospital) ? ($NotificationDetails->hospital == 'Y' ? 'YES' : 'NO') : '-'); ?>

                </td>
                <td class="label-cell">Case No</td>
                <td class="value-cell"><?php echo e($NotificationDetails->hospital_case_no ?? '-'); ?></td>
            </tr>

            <tr>
                <td class="label-cell">Other</td>
                <td class="value-cell">
                    <?php echo e(isset($NotificationDetails->other) ? ($NotificationDetails->other == 'Y' ? 'YES' : 'NO') : '-'); ?>

                </td>
                <td class="label-cell">Case No</td>
                <td class="value-cell"><?php echo e($NotificationDetails->other_case_no ?? '-'); ?></td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Event Reported By</td>
            </tr>

            <tr>
                <td class="label-cell">Reporter Name</td>
                <td class="value-cell"><?php echo e($NotificationDetails->event_report_name ?? '-'); ?></td>
                <td class="label-cell">Employee ID</td>
                <td class="value-cell"><?php echo e($NotificationDetails->ic_passport_no ?? '-'); ?></td>
            </tr>

            <tr>
                <td class="label-cell">Designation</td>
                <td class="value-cell">
                    <?php echo e(getDesignationname($NotificationDetails->event_report_designation ?? '-')); ?>

                </td>
                <td class="label-cell">Phone Number</td>
                <td class="value-cell"><?php echo e($NotificationDetails->phone_no ?? '-'); ?></td>
            </tr>
        </table>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\incident\reporting\exportpdf.blade.php ENDPATH**/ ?>