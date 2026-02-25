<?php $__env->startSection('pdf'); ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #000;
        }

        .section-header {
            background-color: #4a5fc1;
            color: white;
            padding: 8px 10px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .info-table th,
        .info-table td {
            border: 1px solid #999;
            padding: 6px 8px;
            vertical-align: top;
        }

        .info-table th {
            background-color: #f2f2f2;
            text-align: left;
            font-weight: bold;
            width: 25%;
        }

        .full-width {
            width: 100%;
        }

        .pdf-container {
            padding: 10px 20px;
        }

        a {
            color: #0000EE;
            text-decoration: underline;
        }
    </style>

    <div class="pdf-container">

        <!-- Section: General Information -->
        <div class="section-header">General Information</div>
        <table class="info-table">
            <tr>
                <th>Safety Briefing Id</th>
                <td><?php echo e($safetyBriefingByContractor->safety_briefing_auto_id ?? '-'); ?></td>
                <th>Company</th>
                <td><?php echo e($safetyBriefingByContractor->company_name ?? '-'); ?></td>
            </tr>
            <tr>
                <th>Contractor ID</th>
                <td><?php echo e($safetyBriefingByContractor->contractor_id ?? '-'); ?></td>
                <th>Contractor PIC</th>
                <td><?php echo e($safetyBriefingByContractor->contractor_pic ?? '-'); ?></td>
            </tr>
            <tr>
                <th>Contractor PIC Email ID</th>
                <td colspan="3"><?php echo e($safetyBriefingByContractor->contractor_pic_email ?? '-'); ?></td>
            </tr>
        </table>

        <!-- Section: Safety Briefing By Contractor PIC -->
        <div class="section-header">Safety Briefing By Contractor PIC</div>
        <table class="info-table">
            <tr>
                <th>Business Unit</th>
                <td><?php echo e(getBusinessUnit($safetyBriefingByContractor->business_unit) ?? '-'); ?></td>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($safetyBriefingByContractor->business_unit == 1): ?>
                    <th>Line</th>
                    <td><?php echo e(getLineNamebyId($safetyBriefingByContractor->line_id) ?? '-'); ?></td>
                <?php else: ?>
                    <th>Location</th>
                    <td><?php echo e(getLocationName($safetyBriefingByContractor->location) ?? '-'); ?></td>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tr>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($safetyBriefingByContractor->business_unit == 1): ?>
                <tr>
                    <th>Type Name</th>
                    <td><?php echo e(getTypeNamebyId($safetyBriefingByContractor->type_id) ?? '-'); ?></td>
                    <th>Sub Location Name</th>
                    <td><?php echo e(getSubLocationName($safetyBriefingByContractor->sub_location_id) ?? '-'); ?></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <tr>
                <th>Title/Project of Job Awarded</th>
                <td colspan="3"><?php echo e($safetyBriefingByContractor->title_project_job_awarded ?? '-'); ?></td>
            </tr>
            <tr>
                <th>No Of Workers Participating</th>
                <td><?php echo e($safetyBriefingByContractor->no_of_workers ?? '-'); ?></td>
                <th>Start Date</th>
                <td><?php echo e(displayDateFormat($safetyBriefingByContractor->start_date)); ?></td>
            </tr>
            <tr>
                <th>End Date</th>
                <td><?php echo e(displayDateFormat($safetyBriefingByContractor->end_date)); ?></td>
                <th>Safety Briefing Type</th>
                <td><?php echo e(getLearningManagementType($safetyBriefingByContractor->briefing_type) ?? '-'); ?></td>
            </tr>
        </table>

        <!-- Section: Attachments -->
        <div class="section-header">Attachments</div>
        <table class="info-table">
            <tr>
                <th>Payment Receipt</th>
                <td colspan="3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($safetyBriefingByContractorPaymentReceiptUploads->file_path)): ?>
                        <a href="<?php echo e(asset('storage/' . $safetyBriefingByContractorPaymentReceiptUploads->file_path)); ?>"
                            target="_blank">
                            <?php echo e($safetyBriefingByContractorPaymentReceiptUploads->file_original_name ?? '-'); ?>

                        </a>
                    <?php else: ?>
                        -
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Letter Of Award</th>
                <td colspan="3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($safetyBriefingByContractorAwardUploads->file_path)): ?>
                        <a href="<?php echo e(asset('storage/' . $safetyBriefingByContractorAwardUploads->file_path)); ?>"
                            target="_blank">
                            <?php echo e($safetyBriefingByContractorAwardUploads->file_original_name ?? '-'); ?>

                        </a>
                    <?php else: ?>
                        -
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
            </tr>
        </table>

        <!-- Section: HSE Approval -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($safetyBriefingByContractor->contractor_pic_form_status > 1): ?>
            <div class="section-header">HSE Approval</div>
            <table class="info-table">
                <tr>
                    <th>Validity</th>
                    <td colspan="3">
                        <?php echo e(in_array($safetyBriefingByContractor->validity, [6, 12]) ? $safetyBriefingByContractor->validity . ' Months' : '-'); ?>

                    </td>
                </tr>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\safety_briefing_contractor_pic\single_pdf.blade.php ENDPATH**/ ?>