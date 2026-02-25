<?php $__env->startSection('content'); ?>

<?php
    $id = $details["ptw_reporter_id"];
    $empCollection = getemployeesuserid(is_array($id) ? $id : [$id]);
    $emp = $empCollection->first();   

?>

<table role="presentation" width="100%" cellspacing="0" cellpadding="0">
    <tr>
        <td style="font-family:sans-serif;font-size:14px;">

            <table border="1" width="100%" cellspacing="0" cellpadding="5">
                <tbody>
                    <tr>
                        <td colspan="4" align="center"><b>Approval Details</b></td>
                    </tr>

                    <tr>
                        <td><b>HIRA ID</b></td>
                        <td colspan="3"><?php echo e($details["id"]); ?></td>
                    </tr>

                    <tr>
                        <td><b>Reporter Name</b></td>
                        <td colspan="3">
                            <?php echo e(getUsername($details["ptw_reporter_id"])); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>Reporter Designation</b></td>
                        <td colspan="3">
                            <?php echo e(getUserdesignation($details["ptw_reporter_desg_id"])); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>Reported Date & Time</b></td>
                        <td colspan="3">
                            <?php echo e(Displaydatetimeformat($details["ptw_report_datetime"])); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>Reporter Location</b></td>
                        <td colspan="3">
                            <?php echo e($emp ? getLocationName($emp->location) : '-'); ?>

                        </td>
                    </tr>

                    <tr>
                        <td><b>Reporter Project</b></td>
                        <td colspan="3">
                            <?php echo e($emp ? getProjectname($emp->project) : '-'); ?>

                        </td>
                    </tr>

                </tbody>
            </table>

        </td>
    </tr>
</table>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layouts.email', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\emails\ptw\master\hiraApproval.blade.php ENDPATH**/ ?>