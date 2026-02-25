<?php $__env->startSection('title', 'HIRA PDF'); ?>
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


    .risk-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 19px;
        table-layout: fixed;
    }


    .risk-table th,
    .risk-table td {
        border: 1px solid #000;
        padding: 6px 5px;
        vertical-align: top;
        word-wrap: break-word;
    }

    .section-header {
        /* background: #f4dc95; */
        font-weight: bold;
        text-align: left;
        padding: 8px;

    }

    .risk-head th {
        /* background: #f4dc95; */
        font-weight: bold;
        text-align: center;
        font-size: 15px;
    }

    .risk-small {
        text-align: center;
        width: 35px;
    }

    .risk-level-box {
        width: 25px;
        height: 14px;
        border: 1px solid #000;
        display: inline-block;
        margin-right: 5px;
    }

    .list-tight {
        margin: 0;
        padding-left: 14px;
    }

    .list-tight li {
        margin: 0;
        padding: 0;
    }
</style>
<?php $__env->startSection('pdf'); ?>
    <div style="width:100%;">

        
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    HIRA DETAILS - <?php echo e($hiraData->hirarc_unique_id); ?>

                </td>
            </tr>
        </table>

        
        <table class="info-table" style="font-size:18px;">
            <tr>
                <td colspan="4" class="section-header">
                    Basic Details
                </td>
            </tr>

            <tr>
                <td class="label-cell">Hira ID</td>
                <td class="value-cell"><?php echo e($hiraData->hirarc_unique_id); ?></td>
                <td class="label-cell">Reporter Name</td>
                <td class="value-cell"><?php echo e(getUsername($hiraData->reporter_id)); ?></td>
            </tr>

            <tr>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell"><?php echo e(getUserdesignation($hiraData->reporter_designation)); ?></td>
                <td class="label-cell">Reported Date and Time</td>
                <td class="value-cell"><?php echo e(Displaydatetimeformat($hiraData->reported_datetime)); ?></td>
            </tr>

            <tr>
                <td class="label-cell">Company</td>
                <td class="value-cell">
                    <?php echo e(getCompanyname(isset($hiraData->fk_company_id) ? $hiraData->fk_company_id : '-')); ?></td>
                <td class="label-cell">Location Name</td>
                <td class="value-cell">
                    <?php echo e(getLocationname(isset($hiraData->fk_location_id) ? $hiraData->fk_location_id : '-')); ?></td>
            </tr>

            <tr>
                <td class="label-cell">Unit Name</td>
                <td class="value-cell"><?php echo e(getUnitname(isset($hiraData->fk_unit_id) ? $hiraData->fk_unit_id : '-')); ?></td>
                <td class="label-cell">Department Name</td>
                <td class="value-cell">
                    <?php echo e(getDepartment(isset($hiraData->fk_department_id) ? $hiraData->fk_department_id : '-')); ?></td>
            </tr>

            <tr>
                <td class="label-cell">Project</td>
                <td class="value-cell">
                    <?php echo e(getProjectname(isset($hiraData->fk_project_id) ? $hiraData->fk_project_id : '-')); ?></td>
                <td class="label-cell">Doc No</td>
                <td class="value-cell"><?php echo e($hiraData->hira_no); ?></td>
            </tr>

            <tr>
                <td class="label-cell">Review By</td>
                <td class="value-cell"><?php echo e(getUsername($hiraData->review_by)); ?></td>
                <td class="label-cell">Activity Details</td>
                <td class="full-value-cell" colspan="3"><?php echo $hiraData->activity_details; ?></td>
            </tr>

            <tr>
                <td class="label-cell">Issue No</td>
                <td class="value-cell"><?php echo e($hiraData->hira_issue_no); ?></td>
                <td class="label-cell">Issue Date</td>
                <td class="full-value-cell">
                    <?php echo e($hiraData->hira_issue_date ? Displaydateformat($hiraData->hira_issue_date) : ''); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Revision No</td>
                <td class="value-cell"><?php echo e($hiraData->hira_issue_no); ?></td>
                <td class="label-cell">Revision Date</td>
                <td class="full-value-cell">
                    <?php echo e($hiraData->hira_revision_date ? Displaydateformat($hiraData->hira_revision_date) : ''); ?></td>
            </tr>

        </table>


        <table class="risk-table" style="margin-top:15px;">
            <tr>
                <td colspan="13" class="section-header">Risk Details</td>
            </tr>

            <thead class="risk-head">
                <tr>
                    <th style="width:60px;">HIRA No</th>
                    <th style="width:85px;">Department</th>
                    <th style="width:120px;">Activity</th>
                    <th style="width:120px;">Hazard</th>
                    <th class="risk-small">S</th>
                    <th class="risk-small">L</th>
                    <th class="risk-small">RR</th>
                    <th style="width:95px;">Risk Level</th>
                    <th style="width:120px;">Latest Action</th>
                    <th style="width:120px;">Required Action</th>
                    <th style="width:70px;">Status</th>
                    <th style="width:110px;">Recommendation (ATAR)</th>
                    <th style="width:75px;">Send to ATAR</th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $risks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $risk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td><?php echo e($risk->hira_sub_num ?? '-'); ?></td>

                        <td><?php echo e(getDepartment(isset($risk->fk_dept_id) ? $risk->fk_dept_id : '-')); ?></td>

                        <td><?php echo e($risk->aps_details ?? '-'); ?></td>

                        <td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($risk->hazards) && count($risk->hazards)): ?>
                                <ul class="list-tight">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk->hazards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <li><?php echo e($hz->hazard_name); ?></li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                            <?php else: ?>
                                -
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>

                        <td class="risk-small"><?php echo e($risk->severity ?? '-'); ?></td>
                        <td class="risk-small"><?php echo e($risk->likelihood ?? '-'); ?></td>

                        <td class="risk-small"><?php echo e($risk->fk_risk_rate ?? '-'); ?></td>

                        <td>
                            <div
                                style="width:35px;height:18px;border:1px solid #ddd;background:<?php echo e($risk->fk_risk_level_col_code ?? '#fff'); ?>">
                            </div>
                            <span><?php echo e($risk->fk_risk_level_col_code ?? ''); ?></span>
                        </td>

                        <td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($risk->latestActions) && count($risk->latestActions)): ?>
                                <ul class="list-tight">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk->latestActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $la): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <li><?php echo e($la->cause_name); ?></li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                            <?php else: ?>
                                -
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>

                        <td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($risk->requiredActions) && count($risk->requiredActions)): ?>
                                <ul class="list-tight">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk->requiredActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <li><?php echo e($ra->control_name); ?></li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                            <?php else: ?>
                                -
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>

                        <td>
                            <?php echo e($statusDatas[$risk->fk_haz_type_id] ?? ($risk->fk_haz_type_id ?? '-')); ?>

                        </td>

                        <td>
                            <?php echo e($RecoCntrlDatas[$risk->recommened_control] ?? '-'); ?>


                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((int) ($risk->recommened_control ?? 0) === 2 && !empty($risk->recommened_control_text)): ?>
                                <div style="margin-top:4px;font-weight:bold;">
                                    <?php echo e($risk->recommened_control_text); ?>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>

                        <td>
                            <?php echo e($atarStatus[$risk->risk_pro_end_status] ?? ($risk->risk_pro_end_status ?? '-')); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="13" style="text-align:center;">No risk records found.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>


        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approvolData->isNotEmpty()): ?>
            <table class="info-table" style="margin-top:15px;">
                <tr>
                    <td colspan="4" class="section-header">
                        Plant Head Approval
                    </td>
                </tr>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approvolData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->first): ?>
                        <tr>
                            <td colspan="4" style="border: none; height: 15px;"></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <tr>
                        <td class="label-cell">Approved/Rejected By</td>
                        <td class="value-cell"><?php echo e(getUsername($approval->exec_login_id)); ?></td>
                        <td class="label-cell">Approved/Reject Role By</td>
                        <td class="value-cell"><?php echo e(getRoleName($approval->exec_role_id)); ?></td>
                    </tr>

                    <tr>
                        <td class="label-cell">Approved/Reject Designation By</td>
                        <td class="value-cell"><?php echo e(getUserdesignation($approval->exec_des_id)); ?></td>
                        <td class="label-cell">Approved/Rejected Date & Time</td>
                        <td class="value-cell"><?php echo e(Displaydatetimeformat($approval->exec_report_dt)); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">Status</td>
                        <td class="value-cell" colspan="3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->hir_type_id == 2): ?>
                                <span class="status-approved">Approved</span>
                            <?php else: ?>
                                <span class="status-rejected">Rejected</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->hir_type_id == 3): ?>
                        <tr>
                            <td class="label-cell">Rejected for Reason</td>
                            <td class="full-value-cell" colspan="3"><?php echo e($approval->reason); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->hir_type_id == 2): ?>
                        <tr>
                            <td class="label-cell">Approved Reason</td>
                            <td class="full-value-cell" colspan="3"><?php echo e($approval->reason); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapprovaldata->isNotEmpty()): ?>
            <table class="info-table" style="margin-top:15px;">
                <tr>
                    <td colspan="4" class="section-header">
                        Final Approval Details
                    </td>
                </tr>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $finalapprovaldata; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->first): ?>
                        <tr>
                            <td colspan="4" style="border: none; height: 15px;"></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <tr>
                        <td class="label-cell">Approved/Rejected By</td>
                        <td class="value-cell"><?php echo e(getUsername($approval->exec_login_id)); ?></td>
                        <td class="label-cell">Approved/Reject Role By</td>
                        <td class="value-cell"><?php echo e(getRoleName($approval->exec_role_id)); ?></td>
                    </tr>

                    <tr>
                        <td class="label-cell">Approved/Reject Designation By</td>
                        <td class="value-cell"><?php echo e(getUserdesignation($approval->exec_des_id)); ?></td>
                        <td class="label-cell">Approved/Rejected Date & Time</td>
                        <td class="value-cell"><?php echo e(Displaydatetimeformat($approval->exec_report_dt)); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">Status</td>
                        <td class="value-cell" colspan="3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->hir_type_id == 4): ?>
                                <span class="status-approved">Approved</span>
                            <?php else: ?>
                                <span class="status-rejected">Rejected</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->hir_type_id == 5): ?>
                        <tr>
                            <td class="label-cell">Rejected for Reason</td>
                            <td class="full-value-cell" colspan="3"><?php echo e($approval->reason); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->hir_type_id == 4): ?>
                        <tr>
                            <td class="label-cell">Approved Reason</td>
                            <td class="full-value-cell" colspan="3"><?php echo e($approval->reason); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\hira_management\action_pdf.blade.php ENDPATH**/ ?>