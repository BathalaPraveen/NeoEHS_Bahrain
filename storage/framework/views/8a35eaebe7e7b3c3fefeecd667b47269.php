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

        <div class="section-header">Registration of Visitor
        </div>
        <table class="info-table">
            <tr>
                <th>Visitor Id</th>
                <td><?php echo e($visitor_registration->visitor_auto_id ?? '-'); ?></td>
                <th>Company</th>
                <td><?php echo e($visitor_registration->company_name ?? '-'); ?></td>
            </tr>
            <tr>
                <th>Visitor First Name</th>
                <td><?php echo e($users->first_name ?? '-'); ?></td>
                <th>Visitor Last Name</th>
                <td><?php echo e($users->last_name ?? '-'); ?></td>
            </tr>
            <tr>
                <th>Email ID</th>
                <td colspan="3"><?php echo e($visitor_registration->email_id ?? '-'); ?></td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td colspan="3"><?php echo e($visitor_registration->phone_number ?? '-'); ?></td>
            </tr>
            <tr>
                <th>Business Unit</th>
                <td><?php echo e(getBusinessname($visitor_registration->business_unit) ?? '-'); ?></td>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($visitor_registration->business_unit == 1): ?>
                    <th>Line</th>
                    <td><?php echo e(getLineNamebyId($visitor_registration->line_id) ?? '-'); ?></td>
                <?php else: ?>
                    <th>Location</th>
                    <td><?php echo e(getLocationName($visitor_registration->location) ?? '-'); ?></td>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tr>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($visitor_registration->business_unit == 1): ?>
                <tr>
                    <th>Type Name</th>
                    <td><?php echo e(getTypeNamebyId($visitor_registration->type_id) ?? '-'); ?></td>
                    <th>Sub Location Name</th>
                    <td><?php echo e(getSubLocationName($visitor_registration->sub_location) ?? '-'); ?></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <tr>
                <th>Purpose of Visit</th>
                <td colspan="3"><?php echo e($visitor_registration->purpose_of_visit ?? '-'); ?></td>
            </tr>


            <tr>
                <th>ID Type</th>
                <td colspan="3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($visitor_registration->passport_number)): ?>
                        Passport: <?php echo e($visitor_registration->passport_number); ?>

                    <?php elseif(!empty($visitor_registration->ic_number)): ?>
                        IC: <?php echo e($visitor_registration->ic_number); ?>

                    <?php else: ?>
                        -
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Created By</th>
                <td colspan="3"><?php echo e(getusername($visitor_registration->created_by) ?? '-'); ?></td>
            </tr>
            <tr>
                <th>Created At</th>
                <td colspan="3"><?php echo e(displayDateformat($visitor_registration->created_at) ?? '-'); ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td colspan="3"><?php echo getActiveStatus($visitor_registration->status) ?? '-'; ?></td>
            </tr>
        </table>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\visitor_registration\single_pdf.blade.php ENDPATH**/ ?>