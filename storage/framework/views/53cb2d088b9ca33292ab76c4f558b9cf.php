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
                    ASSIGN DOCUMENT DETAILS - <?php echo e($asigndocdata->doc_assign_id); ?>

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
                <td class="label-cell">Assign Document ID</td>
                <td class="value-cell"><?php echo e($asigndocdata->doc_assign_id); ?></td>
                <td class="label-cell">Reporter Name</td>
                <td class="value-cell"> <?php echo e(getUsername($asigndocdata->doc_assign_reporter_id)); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell"> <?php echo e(getDesignationname($asigndocdata->doc_assign_reporter_desg_id)); ?></td>
                <td class="label-cell">Reported Date and Time</td>
                <td class="value-cell"> <?php echo e(Displaydatetimeformat($asigndocdata->doc_assign_report_datetime)); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Company Name</td>
                <td class="value-cell">
                    <?php echo e(getCompanyname(isset($asigndocdata->doc_assign_comp_id) ? $asigndocdata->doc_assign_comp_id : '')); ?>

                </td>
                <td class="label-cell">Location Name</td>
                <td class="value-cell">
                    <?php echo e(getLocationname(isset($asigndocdata->doc_assign_plant_id) ? $asigndocdata->doc_assign_plant_id : '')); ?>

                </td>
            </tr>
            <tr>
                <td class="label-cell">Unit Name</td>
                <td class="value-cell">
                    <?php echo e(getUnitname(isset($asigndocdata->doc_assign_spec_loc_id) ? $asigndocdata->doc_assign_spec_loc_id : '')); ?>

                </td>
                <td class="label-cell">Department Name</td>
                <td class="value-cell">
                    <?php echo e(getDepartment(isset($asigndocdata->doc_assign_dept_id) ? $asigndocdata->doc_assign_dept_id : '')); ?>

                </td>
            </tr>
            <tr>
                <td class="label-cell">Document Name</td>
                <td class="value-cell"> <?php echo e($document_name); ?></td>
                <td class="label-cell">Document Type</td>
                <td class="value-cell"><?php echo e($document_type); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Document Effective start Date</td>
                <td class="value-cell">
                    <?php echo e($asigndocdata->doc_assign_start_date ? Displaydateformat($asigndocdata->doc_assign_start_date) : ''); ?>

                </td>
                <td class="label-cell">Document Effective End Date</td>
                <td class="value-cell">
                    <?php echo e($asigndocdata->doc_assign_end_date ? Displaydateformat($asigndocdata->doc_assign_end_date) : ''); ?>

                </td>
            </tr>
            <tr>
                <td class="label-cell">Assign Employee</td>
                <td class="value-full" colspan="4"> <?php echo e($employees->pluck('emp_name')->implode(', ')); ?></td>
            </tr>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\document_management\assign_document\assigndoc_pdf.blade.php ENDPATH**/ ?>