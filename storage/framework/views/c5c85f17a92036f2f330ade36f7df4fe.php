<?php $__env->startSection('pdf'); ?>
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;" border="1" cellpadding="8">
        <thead>
            <tr>
                <th colspan="2" style="text-align: left; background-color: #4a5fc1; color: white; font-size: 18px;">
                    Contractor Registered Company
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th style="text-align: left; width: 30%; background-color: #f2f2f2;">SSM Number</th>
                <td><?php echo $contractorRegistration->ssm_number; ?></td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">Company Name</th>
                <td><?php echo e($contractorRegistration->company_name); ?></td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">PIC First Name</th>
                <td><?php echo e($contractorRegistration->pic_first_name); ?></td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">PIC Last Name</th>
                <td><?php echo e($contractorRegistration->pic_last_name); ?></td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">Email ID</th>
                <td><?php echo e($contractorRegistration->email_id); ?></td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">Phone Number</th>
                <td><?php echo e($contractorRegistration->phone_number); ?></td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">Attachment</th>
                <td>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($contractorRegistrationDocumentUploads->file_path)): ?>
                        <a href="<?php echo e(asset('storage/' . $contractorRegistrationDocumentUploads->file_path)); ?>" target="_blank">
                            <?php echo e($contractorRegistrationDocumentUploads->file_original_name); ?>

                        </a>
                    <?php else: ?>
                        -
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;"><?php echo e(__('common.created_by')); ?></th>
                <td><?php echo e(getusername($contractorRegistration->created_by)); ?></td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;"><?php echo e(__('common.created_date')); ?></th>
                <td><?php echo e(displayDateformat($contractorRegistration->created_at)); ?></td>
            </tr>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contractorRegistration->updated_by): ?>
                <tr>
                    <th style="text-align: left; background-color: #f2f2f2;">Updated By</th>
                    <td><?php echo e(getusername($contractorRegistration->updated_by)); ?></td>
                </tr>
                <tr>
                    <th style="text-align: left; background-color: #f2f2f2;">Updated At</th>
                    <td><?php echo e(displayDateformat($contractorRegistration->updated_at)); ?></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <tr>
                <th style="text-align: left; background-color: #f2f2f2;"><?php echo e(__('common.status')); ?></th>
                <td><?php echo getActiveStatus($contractorRegistration->status); ?></td>
            </tr>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\contractor_registration\single_pdf.blade.php ENDPATH**/ ?>