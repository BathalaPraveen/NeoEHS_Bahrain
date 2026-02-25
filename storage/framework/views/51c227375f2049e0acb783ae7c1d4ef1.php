<?php $__env->startSection('title', 'Height Permit PDF'); ?>
<style>
    /* ================= PAGE ================= */
    @page {
        margin-bottom: 80px;
    }

    /* ================= COMMON ================= */
    .center {
        text-align: center;
    }

    .no-break {
        page-break-inside: avoid;
    }

    /* ================= SECTION HEADERS ================= */
    .section-header {
        background-color: #1f3b6d;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
        padding: 8px;
        border: 1px solid #000;
        font-size: 14px;
    }

    .sub-header {
        background-color: orange;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
        padding: 6px;
    }

    /* ================= INFO TABLE ================= */
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .info-table td {
        border: 1px solid #000;
        padding: 8px;
        font-size: 11px;
        vertical-align: top;
        word-break: break-word;
    }

    .label {
        width: 20%;
        font-weight: bold;
    }

    .colon {
        width: 5%;
        text-align: center;
    }

    .value {
        width: 25%;
    }

    /* ================= MAIN DATA TABLE ================= */
    .pdf-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 11px;
        margin-bottom: 15px;
    }

    .pdf-table th,
    .pdf-table td {
        border: 1px solid #000;
        padding: 6px;
        vertical-align: middle;
        word-break: break-word;
    }

    .pdf-table th {
        background-color: #1f3b6d;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
    }

    /* ================= IMAGE HANDLING ================= */
    .pdf-image-cell {
        text-align: center;
        vertical-align: middle;
    }

    /* Small images inside tables */
    .pdf-image {
        width: 90px;
        height: 70px;
        object-fit: contain;
        border: 1px solid #000;
    }

    /* Large document images */
    .pdf-image-large {
        width: 200px;
        max-width: 100%;
        height: auto;
        border: 1px solid #000;
        display: block;
        margin: 0 auto;
    }

    /* ================= IMAGE GRID (SAFE FOR PDF) ================= */
    .pdf-image-table {
        width: 100%;
        border-collapse: collapse;
    }

    .pdf-image-table td {
        width: 25%;
        padding: 5px;
        text-align: center;
        vertical-align: top;
    }

    /* ================= DOCUMENT NAME ================= */
    .pdf-doc-name {
        font-size: 11px;
        font-weight: bold;
        text-align: center;
        word-break: break-word;
        padding: 6px;
    }

    /* ================= SECTION TITLE BAR ================= */
    .pdf-section-title {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        margin-bottom: 10px;
    }

    .pdf-section-title td {
        background-color: #1f3b6d;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
        padding: 8px;
        border: 1px solid #000;
        font-size: 13px;
    }

    /* ================= LOG TABLE ================= */
    .pdf-log-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }

    .pdf-log-table td {
        border: 1px solid #000;
        padding: 6px;
        font-size: 11px;
        vertical-align: top;
    }

    /* ================= SPACER ================= */
    .pdf-spacer {
        height: 20px;
        width: 100%;
    }
</style>

<?php $__env->startSection('pdf'); ?>
    <div style="width:100%;">
        
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    Lifting Permit
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">Basic Details</td>
            </tr>

            <tr>
                <td class="label">PTW ID</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e($ptw_lifting_main->ptw_unique_id); ?>

                </td>

                <td class="label">Reporter Name</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(getUsername($ptw_lifting_main->ptw_reporter_id)); ?>

                </td>
            </tr>

            <tr>
                <td class="label">Reporter's Designation</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(getDesignationname($ptw_lifting_main->ptw_reporter_id)); ?>

                </td>

                <td class="label">Reported Date and Time</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(Displaydatetimeformat($ptw_lifting_main->ptw_report_datetime)); ?>

                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">Operating Management Details</td>
            </tr>

            <tr>
                <td class="label"><?php echo e(__('common.company_name')); ?></td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(getCompanyname($ptw_lifting_main->ptw_comp_id)); ?>

                </td>

                <td class="label"><?php echo e(__('common.loc_name')); ?></td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(getLocationname($ptw_lifting_main->ptw_loc_id)); ?>

                </td>
            </tr>

            <tr>
                <td class="label"><?php echo e(__('common.unit_name')); ?></td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(getUnitname($ptw_lifting_main->ptw_unit_id)); ?>

                </td>

                <td class="label"><?php echo e(__('common.dept_name')); ?></td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(getDepartment($ptw_lifting_main->ptw_dept_id)); ?>

                </td>
            </tr>

            <tr>
                <td class="label">Project</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(getProjectname($ptw_lifting_main->ptw_project_id)); ?>

                </td>

                <td class="label">Specific Area</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e($ptw_lifting_main->ptw_exact_location); ?>

                </td>
            </tr>

            <tr>
                <td class="label">Approver</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ptw_lifting_main->ptw_approved_by)))); ?>

                </td>

                <td class="label">Date of Permit</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(Displaydateformat($ptw_lifting_main->ptw_date)); ?>

                </td>
            </tr>

            <tr>
                <td class="label">Valid From</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(Displaytimeformat($ptw_lifting_main->ptw_valid_from)); ?>

                </td>

                <td class="label">Valid To</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(Displaytimeformat($ptw_lifting_main->ptw_valid_to)); ?>

                </td>
            </tr>

            <tr>
                <td class="label">Permit Work Description</td>
                <td class="colon">:</td>
                <td class="value" colspan="4">
                    <?php echo $ptw_lifting_main->ptw_desc; ?>

                </td>
            </tr>
        </table>

        <table class="pdf-table">
            <thead>
                <tr>
                    <th style="width:5%" class="section-header">S.No</th>
                    <th style="width:35%" class="section-header">Risk Control Measures</th>
                    <th style="width:15%" class="section-header">Yes / No / NA</th>
                    <th style="width:25%" class="section-header">Evidence Images</th>
                    <th style="width:20%" class="section-header">Remarks</th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($getprecautiondatas->count()): ?>
                    <?php $slno = 1; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getprecautiondatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $measure): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $item = $itemsByPrecaution[$measure->id] ?? null;
                            $status =
                                $item && !is_null($item->ptw_pre_status)
                                    ? $item->ptw_pre_status
                                    : $measure->required_status;
                            $remarks = $item->ptw_pre_remarks ?? '-';
                            $images = $imagesByPrecaution[$measure->id] ?? collect();
                        ?>

                        <tr>
                            <td class="center"><?php echo e($slno++); ?></td>

                            <td><?php echo $measure->precaution; ?></td>

                            <td class="center">
                                <?php echo e($precaution_status_drop[$status] ?? '-'); ?>

                            </td>

                            <td class="pdf-image-cell">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($images->count()): ?>
                                    <table class="inner-image-table">
                                        <tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <td class="inner-image-cell">
                                                    <img src="<?php echo e(public_path($img->ptw_pre_file_path)); ?>"
                                                        class="pdf-image">
                                                </td>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tr>
                                    </table>
                                <?php else: ?>
                                    No Image
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td><?php echo e($remarks); ?></td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="center">No data available</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <div class="pdf-spacer"></div>


        <table class="pdf-table">
            <thead>
                <tr>
                    <th style="width:20%" class="section-header">HIRA Number</th>
                    <th style="width:50%" class="section-header">Description</th>
                    <th style="width:30%" class="section-header">Image / Document</th>
                </tr>
            </thead>

            <tbody>
                <?php $hasData = false; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ptw_hira; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hira): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedHiraIds->contains($hira->id)): ?>
                        <?php
                            $hasData = true;
                            $filePath = $hira->hira_image ?? null;
                            $ext = $filePath ? strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) : null;
                        ?>

                        <tr>
                            <td class="center"><?php echo e($hira->hira); ?></td>

                            <td><?php echo e($hira->desc ?? '-'); ?></td>

                            <td class="center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filePath): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                        <img src="<?php echo e(public_path($filePath)); ?>" class="pdf-image">
                                    <?php else: ?>
                                        <?php echo e(basename($filePath)); ?>

                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$hasData): ?>
                    <tr>
                        <td colspan="3" class="center">No HIRA data available</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <table class="pdf-section-title">
            <tr>
                <td>Work Location Document</td>
            </tr>
        </table>

        <table class="pdf-table no-break">
            <tbody>
                <tr>
                    <td class="pdf-image-holder">

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($ptw_lifting_img_work)): ?>

                            <?php
                                $docPath = $ptw_lifting_img_work->ptw_pre_file_path ?? '';
                                $docName =
                                    $ptw_lifting_img_work->ptw_pre_filename ?? ($ptw_lifting_img_work->ptw_pre_file_name ?? '');
                                $docExt = strtolower(pathinfo($docName, PATHINFO_EXTENSION));
                                $fullPath = $docPath ? public_path($docPath) : '';
                            ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($fullPath): ?>

                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($docExt, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                    <img src="<?php echo e($fullPath); ?>" class="pdf-image-large">

                                    
                                <?php elseif($docExt === 'pdf'): ?>
                                    <div class="pdf-doc-name">
                                        📄 <?php echo e($docName); ?>

                                    </div>

                                    
                                <?php else: ?>
                                    <div class="pdf-doc-name">
                                        <?php echo e($docName); ?>

                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php else: ?>
                                <div class="pdf-doc-name">N/A</div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php else: ?>
                            <div class="pdf-doc-name">N/A</div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    </td>
                </tr>
            </tbody>
        </table>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ptw_lifting_img_oth && $ptw_lifting_img_oth->count()): ?>

            <table class="pdf-section-title">
                <tr>
                    <td>Other Document Upload</td>
                </tr>
            </table>

            <table class="pdf-table no-break">
                <tbody>
                    <tr>
                        <td>

                            <table class="pdf-doc-table">
                                <tr>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ptw_lifting_img_oth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <?php
                                            $filePath = $doc->ptw_pre_file_path ?? '';
                                            $fileName = $doc->ptw_pre_filename ?? '';
                                            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                            $fullPath = $filePath ? public_path($filePath) : '';
                                        ?>

                                        <td class="pdf-doc-cell">
                                            <div class="pdf-doc-box">

                                                
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                    <img src="<?php echo e($fullPath); ?>" class="pdf-image-large">

                                                    
                                                <?php elseif($ext === 'pdf'): ?>
                                                    <div class="pdf-doc-name">📄 <?php echo e($fileName); ?></div>

                                                    
                                                <?php else: ?>
                                                    <div class="pdf-doc-name"><?php echo e($fileName); ?></div>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            </div>
                                        </td>

                                        
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($key + 1) % 3 == 0): ?>
                                </tr>
                                <tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </tr>
        </table>

        </td>
        </tr>
        </tbody>
        </table>
    <?php else: ?>
        <table class="pdf-table">
            <tr>
                <td class="center">No documents available</td>
            </tr>
        </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($reviewer_log) && $reviewer_log->count()): ?>

            <table class="pdf-section-title">
                <tr>
                    <td>Permit Reviewer Approval Log Details</td>
                </tr>
            </table>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $reviewer_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <table class="pdf-log-table">
                    <tbody>

                        <tr>
                            <td class="label">Status</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                                    Approved
                                <?php elseif($approval->approval_type_id == 2): ?>
                                    Rejected
                                <?php elseif($approval->approval_type_id == 7): ?>
                                    Reopened
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td class="label">Date & Time</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e($approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-'); ?>

                            </td>
                        </tr>

                        <tr>
                            <td class="label">Action By</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e(getUsername($approval->approver_login_id) ?? '-'); ?>

                            </td>

                            <td class="label">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 2): ?>
                                    Rejected Reason
                                <?php elseif($approval->approval_type_id == 1): ?>
                                    Approved Reason
                                <?php elseif($approval->approval_type_id == 7): ?>
                                    Reopen Reason
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="colon">:</td>
                            <td class="value"><?php echo e($approval->fk_approver_app_desc); ?></td>
                        </tr>

                        <?php
                            $images = $getreviewImage->where('fk_ca_log_id', $approval->ptw_app_auto_id);
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($images->count()): ?>
                            <tr>
                                <td class="label">Uploaded Images</td>
                                <td class="colon">:</td>
                                <td colspan="4">
                                    <table class="pdf-image-table">
                                        <tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <?php
                                                    $path = public_path($img->ptw_pre_file_path);
                                                    $ext = strtolower(
                                                        pathinfo($img->ptw_pre_filename, PATHINFO_EXTENSION),
                                                    );
                                                ?>

                                                <td class="pdf-image-cell">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])): ?>
                                                        <img src="<?php echo e($path); ?>" class="pdf-image">
                                                    <?php else: ?>
                                                        <div class="pdf-doc-name"><?php echo e($img->ptw_pre_filename); ?></div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </td>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($key + 1) % 4 == 0): ?>
                                        </tr>
                                        <tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tr>
            </table>
            </td>
            </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </tbody>
        </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($approver_log) && $approver_log->count()): ?>

            <table class="pdf-section-title">
                <tr>
                    <td>Permit Approver Approval Log Details</td>
                </tr>
            </table>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approver_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <table class="pdf-log-table">
                    <tbody>

                        
                        <tr>
                            <td class="label">Status</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 3): ?>
                                    Approved
                                <?php elseif($approval->approval_type_id == 4): ?>
                                    Rejected
                                <?php elseif($approval->approval_type_id == 7): ?>
                                    Reopened
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td class="label">Date & Time</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e($approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-'); ?>

                            </td>
                        </tr>

                        
                        <tr>
                            <td class="label">Action By</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e(getUsername($approval->approver_login_id) ?? '-'); ?>

                            </td>

                            <td class="label">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 4): ?>
                                    Rejected Reason
                                <?php elseif($approval->approval_type_id == 3): ?>
                                    Approved Reason
                                <?php elseif($approval->approval_type_id == 7): ?>
                                    Reopen Reason
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e($approval->fk_approver_app_desc); ?>

                            </td>
                        </tr>

                        
                        <?php
                            $images = $getapproverImage->where('fk_ca_log_id', $approval->ptw_app_auto_id);
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($images->count()): ?>
                            <tr>
                                <td class="label">Uploaded Images</td>
                                <td class="colon">:</td>
                                <td colspan="4">
                                    <table class="pdf-image-table">
                                        <tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <?php
                                                    $filePath = public_path($img->ptw_pre_file_path);
                                                    $ext = strtolower(
                                                        pathinfo($img->ptw_pre_filename, PATHINFO_EXTENSION),
                                                    );
                                                ?>

                                                <td class="pdf-image-cell">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])): ?>
                                                        <img src="<?php echo e($filePath); ?>" class="pdf-image">
                                                    <?php else: ?>
                                                        <div class="pdf-doc-name">
                                                            <?php echo e($img->ptw_pre_filename); ?>

                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </td>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($key + 1) % 4 == 0): ?>
                                        </tr>
                                        <tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tr>
            </table>
            </td>
            </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </tbody>
        </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($final_log) && $final_log->count()): ?>

            <table class="pdf-section-title">
                <tr>
                    <td>Permit Closure Log Details</td>
                </tr>
            </table>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $final_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <table class="pdf-log-table">
                    <tbody>

                        
                        <tr>
                            <td class="label">Status</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 5): ?>
                                    Close Permit
                                <?php elseif($approval->approval_type_id == 6): ?>
                                    Stop Permit
                                <?php elseif($approval->approval_type_id == 7): ?>
                                    Reopened
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td class="label">Date & Time</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e($approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-'); ?>

                            </td>
                        </tr>

                        
                        <tr>
                            <td class="label">Action By</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e(getUsername($approval->approver_login_id) ?? '-'); ?>

                            </td>

                            <td class="label">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 6): ?>
                                    Approved Reason
                                <?php elseif($approval->approval_type_id == 5): ?>
                                    Rejected Reason
                                <?php elseif($approval->approval_type_id == 7): ?>
                                    Reopen Reason
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e($approval->fk_approver_app_desc); ?>

                            </td>
                        </tr>

                        
                        <?php
                            $images = $getfinalImage->where('fk_ca_log_id', $approval->ptw_app_auto_id);
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($images->count()): ?>
                            <tr>
                                <td class="label">Uploaded Images</td>
                                <td class="colon">:</td>
                                <td colspan="4">
                                    <table class="pdf-image-table">
                                        <tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <?php
                                                    $filePath = public_path($img->ptw_pre_file_path);
                                                    $ext = strtolower(
                                                        pathinfo($img->ptw_pre_filename, PATHINFO_EXTENSION),
                                                    );
                                                ?>

                                                <td class="pdf-image-cell">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])): ?>
                                                        <img src="<?php echo e($filePath); ?>" class="pdf-image">
                                                    <?php else: ?>
                                                        <div class="pdf-doc-name">
                                                            <?php echo e($img->ptw_pre_filename); ?>

                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </td>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($key + 1) % 4 == 0): ?>
                                        </tr>
                                        <tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tr>
            </table>
            </td>
            </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </tbody>
        </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>





    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\permit\lifting\action_pdf.blade.php ENDPATH**/ ?>