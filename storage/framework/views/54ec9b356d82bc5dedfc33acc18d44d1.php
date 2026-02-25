<?php $__env->startSection('title', 'View Investigation'); ?>
<?php $__env->startSection('pageurl', admin_url('incident/investigation/list')); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #atar_final_tar_date_time:disabled,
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

        .btn.btn-success.btn-add-small {
            padding: 2px 6px !important;
            font-size: 11px !important;
            line-height: 2 !important;
            height: auto !important;
            min-height: unset !important;
        }

        .btn.btn-success.btn-add-small i {
            font-size: 11px !important;
            line-height: 1 !important;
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
                            <li class="breadcrumb-item" aria-current="page">Incident</li>
                            <li class="breadcrumb-item active" aria-current="page">Investigation List</li>
                            <li class="breadcrumb-item" aria-current="page">Investigation View</li>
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
                                            <h5 class="card-title">View Investigation</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('incident/investigation/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    <?php echo csrf_field(); ?>
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>1. Basic Facts</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Event Date</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydateformat($inc_nodif_data->event_date)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Event Time</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($inc_nodif_data->event_time); ?>


                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.company_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getCompanyname(isset($inc_nodif_data->company_id) ? $inc_nodif_data->company_id : '-')); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.loc_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getLocationname(isset($inc_nodif_data->specific_location_id) ? $inc_nodif_data->specific_location_id : '-')); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.unit_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUnitname(isset($inc_nodif_data->location_id) ? $inc_nodif_data->location_id : '-')); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.dept_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getDepartment(isset($inc_nodif_data->dept_id) ? $inc_nodif_data->dept_id : '-')); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Activity</b>
                                                                </td>
                                                                <td>:</td>
                                                                <td style="text-align: left;" colspan="4">
                                                                    <?php echo e($details['IncidentInvestigationData']['activity'] ?? ''); ?>

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($selectedClass)): ?>
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>2. Incident Classification</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table " style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width:23%" class="tthead"><b>Incident
                                                                            Classification</b></td>
                                                                    <td style="width:2%">:</td>
                                                                    <td style="width:25%" colspan="4">
                                                                        <?php
                                                                            $selectedClass = collect(
                                                                                $inc_class,
                                                                            )->whereIn(
                                                                                'classfication_mst_id',
                                                                                $checkClassify ?? [],
                                                                            );
                                                                            $i = 0;
                                                                        ?>

                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedClass->isNotEmpty()): ?>
                                                                            <table>
                                                                                <tr>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $selectedClass; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                        <td>
                                                                                            &#10003;
                                                                                            &nbsp;<?php echo e($ic['classfication_name']); ?>

                                                                                        </td>
                                                                                        <?php $i++; ?>
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i % 3 == 0): ?>
                                                                                </tr>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tr>
                                        </tbody>

                                        </table>
                                    </div>
                                <?php else: ?>
                                    No data available!
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    </tr>
                                    </table>
                                </div>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['superiorAllDetails'] ?? []) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>3. Supervisor/Superior details</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Employee Name</th>
                                                        <th class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Employee ID</th>
                                                        <th class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Phone</th>
                                                        <th class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Present</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $n = isset($details['superiorAllDetails'])
                                                            ? count($details['superiorAllDetails'])
                                                            : 0;
                                                    ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($n > 0): ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $n; $i++): ?>
                                                            <tr>
                                                                <td style="width: 25%;text-align:left">
                                                                    <?php echo e(getUsername($details['superiorAllDetails'][$i]['name'] ?? '-')); ?>

                                                                </td>
                                                                <td style="width: 25%;text-align:left">
                                                                    <?php echo e($details['superiorAllDetails'][$i]['emp_id'] ?? '-'); ?>

                                                                </td>
                                                                <td style="width: 25%;text-align:left">
                                                                    <?php echo e($details['superiorAllDetails'][$i]['phone'] ?? '-'); ?>

                                                                </td>
                                                                <td style="width: 25%;text-align:left">
                                                                    <?php
                                                                        $present =
                                                                            $details['superiorAllDetails'][$i][
                                                                                'present'
                                                                            ] ?? '';
                                                                    ?>
                                                                    <?php echo e($present == 'Y' ? 'Yes' : ($present == 'N' ? 'No' : '-')); ?>

                                                                </td>
                                                            </tr>
                                                        <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center">No data
                                                                available</td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($investigation_emp) && count($investigation_emp) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>3a. Investigation Team</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center"style="border: 1px solid #ccc;">
                                                            Employee
                                                            Name</th>
                                                        <th class="text-center"style="border: 1px solid #ccc;">
                                                            Employee
                                                            ID</th>
                                                        <th class="text-center"style="border: 1px solid #ccc;">
                                                            Designation</th>
                                                        <th class="text-center"style="border: 1px solid #ccc;">
                                                            Phone
                                                            Number</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $investigation_emp; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e(getUserName($emp->emp_name) ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($emp->emp_id ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e(getUserdesignation($emp->designation_id) ?? '-'); ?>

                                                            </td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($emp->phone_no ?? '-'); ?></td>
                                                        </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12 mt-2 border">
                                            <div class="container-bg p-10">
                                                <h6>Investigation summary</h6>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['incidentTeamSummary']) && $details['incidentTeamSummary']->isNotEmpty()): ?>
                                                <?php
                                                    $summary = $details['incidentTeamSummary']->first();
                                                ?>
                                                <div class="mt-2 mx-2" style="width: 25%;text-align:left">
                                                    <?php echo strip_tags($summary->investigation_team_summary); ?>

                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($inc_nodif_data)): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>4. Who informed about the incident</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Employee ID</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Name</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Designation</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Phone NO</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 25%;text-align:left">
                                                            <?php echo e($inc_nodif_data->ic_passport_no ?? '-'); ?></td>
                                                        <td style="width: 25%;text-align:left">
                                                            <?php echo e($inc_nodif_data->event_report_name ?? '-'); ?>

                                                        </td>
                                                        <td style="width: 25%;text-align:left">
                                                            <?php echo e(getUserdesignation($inc_nodif_data->event_report_designation) ?? '-'); ?>

                                                        </td>
                                                        <td style="width: 25%;text-align:left">
                                                            <?php echo e($inc_nodif_data->phone_no ?? '-'); ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['IncidentInvestigationData']['inc_authority_involved'])): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>5. Was an authority Involved</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <?php
                                                        $involved =
                                                            $details['IncidentInvestigationData'][
                                                                'inc_authority_involved'
                                                            ] ?? null;
                                                    ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($involved === 'Y' || $involved === 'N'): ?>
                                                        <tr>
                                                            <td style="width: 20%;" class="tthead">
                                                                <b>Was an authority Involved</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($involved === 'Y' ? 'Yes' : 'No'); ?>

                                                            </td>
                                                            <td style="width: 20%;">
                                                                <b>Description</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($involved === 'Y'): ?>
                                                                    <?php echo e(strip_tags($details['IncidentInvestigationData']['authority_involved_detail'] ?? '-')); ?>

                                                                <?php else: ?>
                                                                    -
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center"
                                                                style="padding: 8px; border: 1px solid #ddd;">
                                                                No data selected
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['personemptoiInterdetailviewd'] ?? []) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>6(a). Injured Person (IP) Details (provide the details of all IPs involved) -
                                            Employee</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Employee Name
                                                        </th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Employee ID</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Designation</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Department</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Department Head</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $emptoiInterviedetailswdList = $details['personemptoiInterdetailviewd'] ?? []; ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $emptoiInterviedetailswdList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $emptoidt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr class="align-middle">
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e(getUsername($emptoidt->emp_name) ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($emptoidt->emp_id ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e(getUserdesignation($emptoidt->designation) ?? '-'); ?>

                                                            </td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e(getDepartment($emptoidt->department) ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e(getUsername($emptoidt->dept_head) ?? '-'); ?></td>
                                                        </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['personconInterdetailviewd'] ?? []) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>6(b). Injured Person (IP) Details (provide the details of all IPs involved) -
                                            Contractor/Visitor</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Contractor Name
                                                        </th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Designation</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Phone Number</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $ContractorInterviedetailswdList = $details['personconInterdetailviewd'] ?? []; ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $ContractorInterviedetailswdList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $contractordt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr class="align-middle">
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($contractordt->con_name ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($contractordt->contract_designation ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($contractordt->phone_number ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($contractordt->remarks ?? '-'); ?></td>
                                                        </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['IncidentInvestigationData']['competency_records'])): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>7. Competency Records</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%;" class="tthead">
                                                            <b>Competency Record</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td style="width: 75%;text-align:left" colspan="4">
                                                            <?php echo e(strip_tags($details['IncidentInvestigationData']['competency_records'] ?? '-')); ?>

                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['AssetAllDetails'] ?? []) > 0): ?>

                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>8. Asset Details (Provide the details of all assets involved)</h5>
                                    </div>

                                    <?php
                                        $assetDetailsVisible =
                                            isset($details['IncidentInvestigationData']['asset_details']) &&
                                            $details['IncidentInvestigationData']['asset_details'] == 'Y';
                                        $assetList = $details['AssetAllDetails'] ?? [];
                                    ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($details['IncidentInvestigationData']['asset_details']) &&
                                            $details['IncidentInvestigationData']['asset_details'] === 'Y'): ?>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <table class="table " style="width: 100%; margin-bottom: 0;">
                                                    <thead>
                                                        <tr>
                                                            <th style="border: 1px solid #ccc;">Estimated Cost of Damage
                                                            </th>
                                                            <th style="border: 1px solid #ccc;">Name of
                                                                Operator/Driver/Vessel Master</th>
                                                            <th style="border: 1px solid #ccc;">Phone No</th>
                                                            <th style="border: 1px solid #ccc;">Owner/Company Name</th>
                                                            <th style="border: 1px solid #ccc;">Plate No</th>
                                                            <th style="border: 1px solid #ccc;">Plate No</th>
                                                            <th style="border: 1px solid #ccc;">Description</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $assetList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <tr>
                                                                <td style="width: 13%;text-align:left">
                                                                    <?php echo e($asset['est_cost_of_damage'] ?? '-'); ?>

                                                                </td>
                                                                <td style="width: 13%;text-align:left">
                                                                    <?php echo e($asset['name_of_operator_driver_master'] ?? '-'); ?>

                                                                </td>
                                                                <td style="width: 13%;text-align:left">
                                                                    <?php echo e($asset['phone_no'] ?? '-'); ?></td>
                                                                <td style="width: 13%;text-align:left">
                                                                    <?php echo e($asset['owner_comp_name'] ?? '-'); ?></td>
                                                                <td style="width: 13%;text-align:left">
                                                                    <?php echo e($asset['plate_no'] ?? '-'); ?></td>
                                                                <td style="width: 13%;text-align:left">
                                                                    <?php echo e($asset['description'] ?? '-'); ?></td>
                                                            </tr>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            <tr>
                                                                <td colspan="4" class="text-center">No
                                                                    asset data available</td>
                                                            </tr>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="card-body border">
                                            <p> No Data available</p>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['personInterviewd'] ?? []) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>9a. Persons Interviewed - Employee</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Employee Name</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Employee ID</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Designation</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Phone Number</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $personInterviewdList = $details['personInterviewd'] ?? []; ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $personInterviewdList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr class="align-middle">
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e(getUserName($emp->emp_name) ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($emp->emp_id ?? '-'); ?>

                                                            </td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e(getUserdesignation($emp->job_title) ?? '-'); ?>

                                                            </td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($emp->phone ?? '-'); ?>

                                                            </td>
                                                        </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['personconInterviewd'] ?? []) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>9b. Persons Interviewed - Contractor</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Contractor Name
                                                        </th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Designation</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Phone Number</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $ContractorInterviewdList = $details['personconInterviewd'] ?? []; ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $ContractorInterviewdList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $contractor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr class="align-middle">
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($contractor->con_name ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($contractor->job_title ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($contractor->phone ?? '-'); ?></td>
                                                            <td style="width: 25%;text-align:left">
                                                                <?php echo e($contractor->remark ?? '-'); ?></td>
                                                        </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['circumstanceDetails'] ?? []) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>10. Circumstances</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Step 1</th>
                                                        <th></th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Step 2</th>
                                                        <th></th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Step 3</th>
                                                        <th></th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Step 4</th>
                                                        <th></th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Step 5</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $circumstanceList = $details['circumstanceDetails'] ?? [];
                                                        $n = count($circumstanceList);
                                                    ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $n; $i++): ?>
                                                        <tr class="align-middle">
                                                            <td style="width: 20%;text-align:left">
                                                                <?php echo e($circumstanceList[$i]['circumstance_desc'] ?? '-'); ?>

                                                            </td>
                                                            <td class="text-center"><i class="fas fa-arrow-right"
                                                                    style="font-size: 1.5em;"></i></td>
                                                            <td style="width: 20%;text-align:left">
                                                                <?php echo e($circumstanceList[$i]['circumstance_desc_two'] ?? '-'); ?>

                                                            </td>
                                                            <td class="text-center"><i class="fas fa-arrow-right"
                                                                    style="font-size: 1.5em;"></i></td>
                                                            <td style="width: 20%;text-align:left">
                                                                <?php echo e($circumstanceList[$i]['circumstance_desc_three'] ?? '-'); ?>

                                                            </td>
                                                            <td class="text-center"><i class="fas fa-arrow-right"
                                                                    style="font-size: 1.5em;"></i></td>
                                                            <td style="width: 20%;text-align:left">
                                                                <?php echo e($circumstanceList[$i]['circumstance_desc_four'] ?? '-'); ?>

                                                            </td>
                                                            <td class="text-center"><i class="fas fa-arrow-right"
                                                                    style="font-size: 1.5em;"></i></td>
                                                            <td style="width: 20%;text-align:left">
                                                                <?php echo e($circumstanceList[$i]['circumstance_desc_five'] ?? '-'); ?>

                                                            </td>
                                                        </tr>
                                                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['IncidentInvestigationData']['immediate_causes'])): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>11. Immediate Causes</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:left;width: 20%;" class="tthead">
                                                            <b>Description</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%;text-align:left">
                                                            <?php echo e(strip_tags($details['IncidentInvestigationData']['immediate_causes'] ?? '')); ?>

                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['IncidentInvestigationData']['possible_root_causes'])): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>12. Possible Root Causes</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:left;width: 20%;" class="tthead">
                                                            <b>Description</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%;text-align:left">
                                                            <?php echo e(strip_tags($details['IncidentInvestigationData']['possible_root_causes'] ?? '')); ?>

                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['IncidentInvestigationData']['contribute_causal_factor'])): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>13. Contributing Causal Factors</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%; text-align:left;">
                                                            <b>Description</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%;text-align:left">
                                                            <?php echo e(strip_tags($details['IncidentInvestigationData']['contribute_causal_factor'] ?? '')); ?>

                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['rootUpload']->description)): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>14. Root cause analysis</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:left;width: 20%;" class="tthead">
                                                            <b>Description</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%;text-align:left">
                                                            <?php echo e(strip_tags($details['rootUpload']->description ?? '')); ?>

                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['IncidentInvestigationData']['hazard_risk_identify'])): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>
                                            <h5>15. Was the Hazard/Risk Identified</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <?php
                                                        $involvedAuthority =
                                                            $details['IncidentInvestigationData'][
                                                                'hazard_risk_identify'
                                                            ] ?? null;
                                                    ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($involvedAuthority === 'Y' || $involvedAuthority === 'N'): ?>
                                                        <tr>
                                                            <td style="width: 20%; text-align:left;">
                                                                <b>Was an authority Involved</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td colspan="4" style="width: 75%;text-align:left">
                                                                <?php echo e($involvedAuthority === 'Y' ? 'Yes' : 'No'); ?>

                                                            </td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center"
                                                                style="padding: 8px; border: 1px solid #ddd;">
                                                                No data selected
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['activePlanAllDetails'] ?? []) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>16. Action Plan (All action to be transferred
                                            to "Incident/Accident Tracking and Recording Register")</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th class="align-middle text-center"
                                                            style="border: 1px solid #ccc;">Corrective /
                                                            Preventive</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Responsible By</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $AtarInterviewdList = $details['activePlanAllDetails'] ?? []; ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $AtarInterviewdList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $atarDetail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr class="align-middle">
                                                            <td style="text-align:left">
                                                                <?php echo e($atarDetail->ca_pa_desc ?? '-'); ?></td>
                                                            <td style="text-align:left">
                                                                <?php echo e(getUserName($atarDetail->resposibility_id) ?? '-'); ?>

                                                            </td>
                                                            <td style="text-align:left">
                                                                <?php echo e(Displaydateformat($atarDetail->date_by_when ?? '-')); ?>

                                                            </td>
                                                        </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['attachAllDetail'] ?? []) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>17. Attachments (Witness statement, training record,
                                            photo/sketch, division report etc)</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead class="table-light text-center">
                                                    <tr>
                                                        <th class="text-left"style="border: 1px solid #ccc;">Uploaded File
                                                        </th>
                                                        <th class="text-left"style="border: 1px solid #ccc;">Description
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $AtarInterviewdList = $details['attachAllDetail'] ?? []; ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $AtarInterviewdList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $atarDetail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr>
                                                            <td style="text-align: left;">
                                                                <?php
                                                                    $filePath =
                                                                        '/' .
                                                                        ($atarDetail['file_path'] ?? '') .
                                                                        '/' .
                                                                        ($atarDetail['file_name'] ?? '');
                                                                    $ext = strtolower($atarDetail['file_ext'] ?? '');
                                                                ?>

                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                                    <img src="<?php echo e(asset($filePath)); ?>"
                                                                        alt="Uploaded Image" class="img-thumbnail"
                                                                        style="max-width: 200px; max-height: 150px;">
                                                                <?php elseif($ext === 'pdf'): ?>
                                                                    <a href="<?php echo e(asset($filePath)); ?>" target="_blank">
                                                                        📄 View Document
                                                                    </a>
                                                                <?php else: ?>
                                                                    <span class="text-muted">Unsupported
                                                                        file</span>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </td>
                                                            <td style="text-align: left;">
                                                                <?php echo e($atarDetail['description'] ?? '-'); ?></td>
                                                        </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        <tr>
                                                            <td colspan="2" class="text-left">No uploaded
                                                                files available.</td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['IncidentInvestigationData']['accitent_avoidable'])): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>18. This accident is avoidable</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <?php
                                                        $involvedAccident =
                                                            $details['IncidentInvestigationData'][
                                                                'accitent_avoidable'
                                                            ] ?? null;
                                                    ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($involvedAccident === 'Y' || $involvedAccident === 'N'): ?>
                                                        <tr>
                                                            <td style="width: 20%;text-align:left;">
                                                                <b>This accident is avoidable</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($involvedAccident === 'Y' ? 'Yes' : 'No'); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align:left;">
                                                                <b>Description</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($involvedAccident === 'Y'): ?>
                                                                    <?php echo e(strip_tags($details['IncidentInvestigationData']['accitent_avoidable_des'] ?? '-')); ?>

                                                                <?php else: ?>
                                                                    -
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center"
                                                                style="padding: 8px; border: 1px solid #ddd;">
                                                                No data selected
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['IncidentInvestigationData']['invest_proposed_action'])): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>19. Proposed Action/Recommendation</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:left; width: 20%;" class="tthead">
                                                            <b>Description</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%; text-align:left">
                                                            <?php echo e(strip_tags($details['IncidentInvestigationData']['invest_proposed_action'] ?? '')); ?>

                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($review_data) && count($review_data) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>Reviewed Log Details</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $review_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <div class="table-responsive table-bordered">
                                                <table class="table  mb-2">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Name</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getUserName($data->approver_log_id) ?? 'N/A'); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Reviewed Date and Time</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(Displaydatetimeformat($data->approval_date_time)); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Remark</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($data->app_description); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Review
                                                                    Status</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($data->approval_type_id == 1 ? 'Approval' : ($data->approval_type_id == 2 ? 'Reject' : 'Pending')); ?>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($verified_data) && count($verified_data) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>Verified Log Details</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $verified_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <div class="table-responsive table-bordered">
                                                <table class="table mb-2">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Name</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getUserName($data->approver_log_id) ?? 'N/A'); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Verified Date and Time</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(Displaydatetimeformat($data->approval_date_time)); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Remark</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($data->app_description); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Verify
                                                                    Status</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($data->approval_type_id == 3 ? 'Approval' : ($data->approval_type_id == 4 ? 'Reject' : 'Pending')); ?>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($approved_data) && count($approved_data) > 0): ?>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>Approved Log Details</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approved_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <div class="table-responsive table-bordered">
                                                <table class="table  mb-2">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Name</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getUserName($data->approver_log_id) ?? 'N/A'); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Approved Date and Time</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(Displaydatetimeformat($data->approval_date_time)); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Remark</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($data->app_description); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>Approve Status</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($data->approval_type_id == 5 ? 'Approval' : ($data->approval_type_id == 6 ? 'Reject' : 'Pending')); ?>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\incident\investigation\view.blade.php ENDPATH**/ ?>