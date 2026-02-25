<?php $__env->startSection('title', 'Manage Document PDF'); ?>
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
                    DOCUMENT MANAGEMENT DETAILS - <?php echo e($documentData->document_id); ?>

                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    Basic Details
                </td>
            </tr>
            <tr>
                <td class="label-cell">Document Management ID</td>
                <td class="value-cell"> <?php echo e($documentData->document_id); ?></td>
                <td class="label-cell">Reporter Name</td>
                <td class="value-cell"><?php echo e(getUsername($documentData->document_reporter_id)); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell"><?php echo e(getDesignationname($documentData->document_reporter_desg_id)); ?></td>
                <td class="label-cell">Reported Date and Time</td>
                <td class="value-cell"> <?php echo e(Displaydatetimeformat($documentData->document_report_datetime)); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Company Name</td>
                <td class="value-cell">
                    <?php echo e(getCompanyname(isset($documentData->document_comp_id) ? $documentData->document_comp_id : '-')); ?>

                </td>
                <td class="label-cell">Location Name</td>
                <td class="value-cell">
                    <?php echo e(getLocationname(isset($documentData->document_spec_loc_id) ? $documentData->document_spec_loc_id : '-')); ?>

                </td>
            </tr>
            <tr>
                <td class="label-cell">Unit Name</td>
                <td class="value-cell">
                    <?php echo e(getUnitname(isset($documentData->document_plant_id) ? $documentData->document_plant_id : '-')); ?></td>
                <td class="label-cell">Department Name</td>
                <td class="value-cell">
                    <?php echo e(getDepartment(isset($documentData->document_dept_id) ? $documentData->document_dept_id : '-')); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Document Type Name</td>
                <td class="value-cell"> <?php echo e($document_type->doc_document_type ?? ''); ?></td>
                <td class="label-cell">Document Name</td>
                <td class="value-cell"> <?php echo e($documentData->document_doc_name); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Document Description</td>
                <td class="full-value-cell" colspan="4"> <?php echo e(strip_tags($documentData->document_desc)); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Create New Document</td>
                <td class="full-value-cell" colspan="4"> <?php echo e(strip_tags($documentData->document_new_doc)); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Uploaded Images</td>
                <td class="full-value-cell" colspan="3">
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-start; max-width: 100%;">
                        <?php
                            $image = $image->where('fk_document_main_id', $documentData->document_auto_id);
                        ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($image->isNotEmpty()): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actimg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <?php
                                    $filePath = $actimg->document_file_path;
                                    $fileFullpath = !empty($filePath)
                                        ? asset('/' . $filePath)
                                        : asset('assets/images/photo.png');
                                    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                                ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($extension, $imageExtensions)): ?>
                                    <a data-fancybox="gallery" href="<?php echo e($fileFullpath); ?>"
                                        style="display: block; width: 20%; height: 20%;">
                                        <img src="<?php echo e($fileFullpath); ?>" alt="Document Image"
                                            style="width: 20%; height: 20%; object-fit: cover; border-radius: 5px;" />
                                    </a>
                                <?php else: ?>
                                    <div style="display: block; width: 20%; height: 20%;">
                                        <a href="<?php echo e($fileFullpath); ?>" target="_blank"><?php echo e(basename($filePath)); ?></a>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <?php else: ?>
                            <p>No images uploaded.</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </td>
            </tr>
        </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($approvels) && $approvels->count()): ?>
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        Approval Details
                    </td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approvels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->first): ?>
                        <tr>
                            <td colspan="4" style="border: none; height: 15px;"></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr>
                        <td class="label-cell">Approver Name</td>
                        <td class="value-cell"> <?php echo e(getUsername($c->approver_log_id)); ?></td>
                        <td class="label-cell">Approval Status</td>
                        <td class="value-cell"> <?php echo e($c->approval_type_id != '3' ? 'Approved' : 'Rejected'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">Remarks</td>
                        <td class="full-value-cell" colspan="4"> <?php echo e($c->doc_appr_desc); ?></td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\document_management\manage_document\docmanage_pdf.blade.php ENDPATH**/ ?>