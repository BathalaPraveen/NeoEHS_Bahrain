<?php $__env->startSection('title', 'Safety Returned Equipment'); ?>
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
                    Safety Returned Equipment
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Basic Details</td>
            </tr>

            <tr>
                <td class="label-cell"><?php echo e(__('common.company_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getCompanyname($listreturndata[0]->fk_company_id)); ?>

                </td>

                <td class="label-cell"><?php echo e(__('common.loc_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getLocationname($listreturndata[0]->fk_location_id)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell"><?php echo e(__('common.unit_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getUnitname($listreturndata[0]->fk_plant_id)); ?>

                </td>

                <td class="label-cell"><?php echo e(__('common.dept_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getDepartment($listreturndata[0]->fk_department_id)); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell">Employee Name</td>
                <td class="value-cell">
                    <?php echo e(getUsername($listreturndata[0]->emp_id)); ?>

                </td>

                <td class="label-cell">Category</td>
                <td class="value-cell">
                    <?php echo e($category_name ?? '-'); ?>

                </td>
            </tr>

            <tr>
                <td class="label-cell">Subcategory</td>
                <td class="value-cell" colspan="3">
                    <?php echo e($subcategory_name ?? '-'); ?>

                </td>
            </tr>
        </table>

        <table class="info-table" style="margin-top: 15px;">
            <tr>
                <td colspan="5" class="section-header">Returned Equipment Details</td>
            </tr>

            <tr class="table-head">
                <td>Equipment Name</td>
                <td>Equipment Image</td>
                <td>Returned Quantity</td>
                <td>Is Usable</td>
                <td>Returned Date</td>
            </tr>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($viewequipdata) && count($viewequipdata)): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $viewequipdata; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="value-cell text-center">
                            <?php echo e($data->equipment ?? '-'); ?>

                        </td>

                        <td class="value-cell text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($data->equipment_filepath)): ?>
                                <img src="<?php echo e(asset('/' . $data->equipment_filepath)); ?>"
                                    style="width:50px;height:50px;object-fit:contain;">
                            <?php else: ?>
                                -
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>

                        <td class="value-cell text-center">
                            <?php echo e(($data->return_quantity ?? 0) > 0 ? $data->return_quantity : '-'); ?>

                        </td>

                        <td class="value-cell text-center">
                            <?php echo e($data->isusable == 1 ? 'YES' : 'NO'); ?>

                        </td>

                        <td class="value-cell text-center">
                            <?php echo e(!empty($data->created_at) ? Displaydateformat($data->created_at) : '-'); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="value-cell text-center">
                        No data found
                    </td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </table>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\safety\return\action_pdf.blade.php ENDPATH**/ ?>