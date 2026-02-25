<?php $__env->startSection('title', 'View Inspection'); ?>
<?php $__env->startSection('pageurl', admin_url('monthly_inspection/list')); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #obs_assigner_target_date:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }

        .btn-success {
            background-color: rgb(40, 167, 69);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }

        .btn-danger {
            background-color: rgb(220, 53, 69);
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item">Inspection Management</li>
                            <li class="breadcrumb-item active">Inspection List</li>
                            <li class="breadcrumb-item" aria-current="page">View Inspection</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body ">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">View Inspection</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('monthly_inspection/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonBack::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalac7f69088198ba705a69e62a8d0c30a0)): ?>
<?php $attributes = $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0; ?>
<?php unset($__attributesOriginalac7f69088198ba705a69e62a8d0c30a0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalac7f69088198ba705a69e62a8d0c30a0)): ?>
<?php $component = $__componentOriginalac7f69088198ba705a69e62a8d0c30a0; ?>
<?php unset($__componentOriginalac7f69088198ba705a69e62a8d0c30a0); ?>
<?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Basic
                                                    Details</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Inspection
                                                                        ID</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($inspectionData->ins_id); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter
                                                                        Name</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername($inspectionData->ins_reporter_id)); ?>

                                                                    <input type="hidden" id="supperviser_reporter_id"
                                                                        name="supperviser_reporter_id"
                                                                        value="<?php echo e($inspectionData->ins_reporter_id); ?>">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                        Designation</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getDesignationname($inspectionData->ins_reporter_desg_id)); ?>

                                                                    <input type="hidden" id="fk_obs_supervisor_des_id"
                                                                        name="fk_obs_supervisor_des_id"
                                                                        value="<?php echo e($inspectionData->ins_reporter_desg_id); ?>">
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reported Date
                                                                        and Time</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydatetimeformat($inspectionData->ins_report_datetime)); ?>

                                                                </td>
                                                            </tr>

                                                            <tr>

                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.company_name')); ?></b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getCompanyname(isset($inspectionData->ins_comp_id) ? $inspectionData->ins_comp_id : '-')); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.loc_name')); ?></b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getLocationname(isset($inspectionData->ins_area_id) ? $inspectionData->ins_area_id : '-')); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>

                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.unit_name')); ?></b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUnitname(isset($inspectionData->ins_building_id) ? $inspectionData->ins_building_id : '-')); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.dept_name')); ?></b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getDepartment(isset($inspectionData->ins_dept_id) ? $inspectionData->ins_dept_id : '-')); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>

                                                                <td style="width: 20%; text-align: left;"><b>Project</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getProjectname(isset($inspectionData->ins_project_id) ? $inspectionData->ins_project_id : '-')); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b> Category</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($inspcat); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>

                                                                <td style="width: 20%; text-align: left;"><b>Date of
                                                                        Inspection</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;" colspan="4">
                                                                    <?php echo e(Displaydateformat($inspectionData->ins_date)); ?>

                                                                </td>
                                                            </tr>


                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table">
                                                            <thead
                                                                style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                                <tr>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        Items to be checked
                                                                    </th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        Outcome</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="subcategory_table"
                                                                style="border: 1px solid lightgray;">
                                                                <?php if (!empty($subcategorydata)): ?>
                                                                <?php
                                                                                            $groupedItems = [];
                                                                                            $slno = 1;
                                                                                            $description = [];
                                                                                            foreach ($subcategorydata as $item) {
                                                                                                $groupedItems[$item->subcategory][] = $item;
                                                                                            }
                                                                                            foreach ($groupedItems as $subcategory => $items): ?>

                                                                <tr class="bg-light font-weight-bold">
                                                                    <td colspan="4" style="text-align:left;"
                                                                        class="text-left p-3"
                                                                        style="border: 1px solid lightgray; font-size:12px">
                                                                        <?= htmlspecialchars($subcategory) ?>
                                                                    </td>
                                                                </tr>

                                                                <?php foreach ($items as $key => $item):
                                                                                                    $desc = '-';
                                                                                                    $outcome = '0' ?>

                                                                <?php if (!empty($itemData)) {
                                                                                                        foreach ($itemData as $key => $itemvalue):

                                                                                                            if ($itemvalue->fk_item_subcatdata_id == $item->id) {

                                                                                                                $desc = $itemvalue->insp_desc;
                                                                                                                $outcome = $itemvalue->insp_item_condition;
                                                                                                            } ?>

                                                                <?php endforeach;
                                                                                                    } ?>


                                                                <tr class="border-top border-secondary"
                                                                    style="border: 1px solid lightgray;">
                                                                    <?php
                                                                    $currentSlno = $slno++;
                                                                    $description[$item->id] = $desc;
                                                                    $serialNumbers[$item->id] = $currentSlno;
                                                                    ?>
                                                                    <td class="text-left align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?= $currentSlno ?>
                                                                    </td>
                                                                    <td class="text-left align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?= $item->subcategorydata ?>
                                                                    </td>
                                                                    <td class="text-center align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?= $monthly_status[$outcome] ?>
                                                                    </td>
                                                                    <td class="text-left align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?= $desc ?>
                                                                    </td>
                                                                </tr>

                                                                <?php endforeach; ?>
                                                                <?php endforeach; ?>
                                                                <?php else: ?>
                                                                <tr>
                                                                    <td colspan="4"
                                                                        style="text-align: center; border: 1px solid lightgray;">
                                                                        No data available
                                                                    </td>
                                                                </tr>
                                                                <?php endif; ?>
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($evidenceData) && count($evidenceData) > 0): ?>
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Evidence Attachments</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        S.NO</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        Evidence Images</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="subcategory_table"
                                                                style="border: 1px solid lightgray;">
                                                                <?php
                                                                                            $groupedEvidence = [];
                                                                                            foreach ($evidenceData as $image) {
                                                                                                $groupedEvidence[$image->fk_img_subcatdata_id][] = $image;
                                                                                            }

                                                                                            foreach ($groupedEvidence as $fk_subcatdata_id => $images) {
                                                                                                $sno = $serialNumbers[$fk_subcatdata_id] ?? '';
                                                                                                $descriptions = $description[$fk_subcatdata_id] ?? '';
                                                                                            ?>
                                                                <tr>
                                                                    <td class="text-center align-middle"
                                                                        style="border: 1px solid lightgray; font-size:12px">
                                                                        <?php echo $sno; ?>
                                                                    </td>
                                                                    <td class="text-center align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?php foreach ($images as $image) { ?>
                                                                        <img src="<?php echo admin_url($image->insp_file_path); ?>"
                                                                            alt="Evidence Image"
                                                                            style="width: 3cm; height: 2cm; margin-right: 5px;">
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td class="align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?php echo $descriptions; ?>
                                                                    </td>
                                                                </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\inspection\monthly_inspection\view.blade.php ENDPATH**/ ?>