<?php $__env->startSection('content'); ?>
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; width: 100%;" width="100%">
    <tr>
        <td style="font-family: sans-serif; font-size: 14px;">

            <table role="presentation" border="1" cellpadding="0" cellspacing="0"
                style="border-collapse: separate; width: 100%;" width="100%">
                <tbody style="font-family:Nakheel Headline">

                    <!-- HEADER -->
                    <tr>
                        <td colspan="4" align="center">
                            <b>HIRA Details</b>
                        </td>
                    </tr>

                    <tr>
                        <td><b>HIRA ID</b></td>
                        <td colspan="3"><?php echo e($details['id']); ?></td>
                    </tr>

                    <tr>
                        <td><b>Permit Type</b></td>
                        <td colspan="3">
                            <?php echo e(ALL_PERMIT_DROP[$details['permit']] ?? '-'); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>HIRA Number</b></td>
                        <td colspan="3"><?php echo e($details['hira']); ?></td>
                    </tr>

                    <tr>
                        <td><b>Reporter Name</b></td>
                        <td colspan="3">
                            <?php echo e(getUsername($details['ptw_reporter_id'])); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>Reporter Designation</b></td>
                        <td colspan="3">
                            <?php echo e(getUserdesignation($details['ptw_reporter_desg_id'])); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>Reported Date & Time</b></td>
                        <td colspan="3">
                            <?php echo e(Displaydatetimeformat($details['ptw_report_datetime'])); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>Project</b></td>
                        <td colspan="3">
                            <?php echo e(getProjectname($details['ptw_reporter_proj_id'])); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>Description</b></td>
                        <td colspan="3">
                            <?php echo e($details['desc'] ?? '-'); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>Status</b></td>
                        <td colspan="3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['approve_status'] == 1): ?>
                                Approved
                            <?php elseif($details['approve_status'] == 2): ?>
                                Rejected
                            <?php else: ?>
                                Pending
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['approve_status'] == 1): ?>
                    <tr>
                        <td><b>Approved Reason</b></td>
                        <td colspan="3">
                            <?php echo e($details['approve_desc'] ?? '-'); ?>

                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['approve_status'] == 2): ?>
                    <tr>
                        <td><b>Rejected Reason</b></td>
                        <td colspan="3">
                            <?php echo e($details['approve_desc'] ?? '-'); ?>

                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['approve_date'])): ?>
                    <tr>
                        <td><b>Approval Date</b></td>
                        <td colspan="3">
                            <?php echo e(Displaydatetimeformat($details['approve_date'])); ?>

                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </tbody>
            </table>

        </td>
    </tr>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layouts.email', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\emails\ptw\master\hiraemail.blade.php ENDPATH**/ ?>