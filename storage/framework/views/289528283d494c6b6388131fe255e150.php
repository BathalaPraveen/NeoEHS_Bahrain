<?php $__env->startSection('title', 'View Manage Document'); ?>
<?php $__env->startSection('pageurl', admin_url('manage_document/list')); ?>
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
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item">Document Management</li>
                            <li class="breadcrumb-item"><a href="<?php echo e(admin_url('manage_document/list')); ?>"
                                    class="">Manage Document</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Document view</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">Document Management View</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('manage_document/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <hr />
                                <div class="card">
                                    <div class="card-body ">
                                        <?php
                                            $url = 'manage_document/add/saveApproveStatus';
                                        ?>
                                        <form method="POST" id="observationView" action="<?php echo e(admin_url($url)); ?>"
                                            enctype="multipart/form-data">
                                            <?php echo csrf_field(); ?>
                                            <div class="row">
                                                <!-- Personal Details Card -->
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Basic Details</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Document
                                                                                    ID</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e($documentData->document_id); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter
                                                                                    Name</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUsername($documentData->document_reporter_id)); ?>

                                                                                <input type="hidden"
                                                                                    id="supperviser_reporter_id"
                                                                                    name="supperviser_reporter_id"
                                                                                    value="<?php echo e($documentData->obs_reporter_id); ?>">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter's
                                                                                    Designation</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getDesignationname($documentData->document_reporter_desg_id)); ?>

                                                                                <input type="hidden"
                                                                                    id="fk_obs_supervisor_des_id"
                                                                                    name="fk_obs_supervisor_des_id"
                                                                                    value="<?php echo e($documentData->obs_reporter_desg_id); ?>">
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reported
                                                                                    Date and Time</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(Displaydatetimeformat($documentData->document_report_datetime)); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.company_name')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getCompanyname(isset($documentData->document_comp_id) ? $documentData->document_comp_id : '-')); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.loc_name')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getLocationname(isset($documentData->document_spec_loc_id) ? $documentData->document_spec_loc_id : '-')); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.unit_name')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUnitname(isset($documentData->document_plant_id) ? $documentData->document_plant_id : '-')); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.dept_name')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getDepartment(isset($documentData->document_dept_id) ? $documentData->document_dept_id : '-')); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Document
                                                                                    Name
                                                                                </b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(strip_tags($documentData->document_doc_name)); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Document
                                                                                    Type</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e($document_type->doc_document_type ?? ''); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Create New
                                                                                    Description</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e(strip_tags($documentData->document_new_doc)); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Document
                                                                                    Description</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e(strip_tags($documentData->document_desc)); ?>

                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($image)): ?>
                                                                <label class="mt-2 mb-2 ml-2">&nbsp;&nbsp;&nbsp;Uploaded
                                                                    Images:</label>
                                                                <div class="row col-md-12">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $akey => $attachmnt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <?php
                                                                            $filepath =
                                                                                $attachmnt['document_file_path'] ?? '';
                                                                            $filename =
                                                                                $attachmnt['document_filename'] ?? '';
                                                                            $fileext = strtolower(
                                                                                pathinfo($filepath, PATHINFO_EXTENSION),
                                                                            );
                                                                            $fullpath = asset($filepath);
                                                                            $isImage = in_array($fileext, [
                                                                                'jpg',
                                                                                'jpeg',
                                                                                'png',
                                                                                'gif',
                                                                                'bmp',
                                                                            ]);
                                                                        ?>
                                                                        <div class="col-md-3 imagepopcombine"
                                                                            id="imagepopcombine_<?php echo e($akey); ?>">
                                                                            <div class="fileinput fileinput-new"
                                                                                data-provides="fileinput">
                                                                                <div class="fileinput-preview img-thumbnail"
                                                                                    style="width: 200px; height: 150px; overflow: hidden;">
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isImage): ?>
                                                                                        <img src="<?php echo e($fullpath); ?>"
                                                                                            alt="<?php echo e($filename); ?>"
                                                                                            style="width: 100%; height: auto;" />
                                                                                        <div class="popupgal mt-1">
                                                                                            <a data-fancybox="gallery"
                                                                                                href="<?php echo e($fullpath); ?>">
                                                                                            </a>
                                                                                        </div>
                                                                                    <?php else: ?>
                                                                                        <a href="<?php echo e($fullpath); ?>"
                                                                                            target="_blank">
                                                                                            <?php echo e($filename ?? 'View Document'); ?>

                                                                                        </a>
                                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($approvels) && $approvels->count()): ?>
                                                        <div class="card p-3 mt-2">
                                                            <div class="container-bg p-9">
                                                                <b>Approval Details</b>
                                                            </div>
                                                            <div class="table-responsive table-bordered ">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approvels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <table width="100%"
                                                                        style="border: 1px solid #bcbcc1;"
                                                                        class="table table-striped mt-2">
                                                                        <tr>
                                                                            <td style="width:23%"><b>Approver Name</b></td>
                                                                            <td style="width:2%">:</td>
                                                                            <td style="width:25%">
                                                                                <?php echo e(getUsername($c->approver_log_id)); ?></td>
                                                                            <td style="width:23%"><b>Approval Status</b>
                                                                            </td>
                                                                            <td style="width:2%">:</td>
                                                                            <td style="width:25%">
                                                                                <?php echo e($c->approval_type_id != '3' ? 'Approved' : 'Rejected'); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><b>Remarks</b></td>
                                                                            <td>:</td>
                                                                            <td colspan="4"
                                                                                style="text-align: left; padding-left: 90px;">
                                                                                <?php echo e($c->doc_appr_desc); ?>

                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php
                                                        $user_id = Auth::id();
                                                        $userRoleId = getUserRoleId($user_id);
                                                    ?>
                                                    
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        ((in_array($userRoleId, DOCPERM['view_supadmin']) ||
                                                            in_array($userRoleId, DOCPERM['view_ad']) ||
                                                            in_array($userRoleId, DOCPERM['plant_head'])) &&
                                                            ($documentData->document_appr_status = 1)) ||
                                                            ($documentData->document_appr_status != 0 && $documentData->document_appr_status != 2)): ?>
                                                        <!-- Status Details -->
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Approval</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <input type="hidden" id="document_auto_id"
                                                                        name="document_auto_id"
                                                                        value="<?php echo e($documentData->document_auto_id); ?>">
                                                                    <input type="hidden" id="document_reporter_id"
                                                                        name="document_reporter_id"
                                                                        value="<?php echo e($documentData->document_reporter_id); ?>">
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Remarks</label>
                                                                            <textarea id="doc_appr_desc" class="form-control" name="doc_appr_desc" rows="4" cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger other_cert_start_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="document_appr_status"
                                                                    value="<?php echo e($documentData->document_appr_status); ?>" />
                                                            </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                                $documentData->document_appr_status == 1 ||
                                                                    $documentData->document_appr_status == 3 ||
                                                                    $documentData->document_appr_status == 1): ?>
                                                                <div class="form-group m-t-10"
                                                                    style="text-align: center;">
                                                                    <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                        <input type="submit" class="btn btn-success"
                                                                            name="approve" value="Approve" />
                                                                        <input type="submit" class="btn btn-danger"
                                                                            name="reject" value="Reject" />
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
            <?php $__env->stopSection(); ?>
            <?php $__env->startPush('script'); ?>
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#observationView').validate({
                            ignore: [],
                            rules: {
                                doc_appr_desc: {
                                    required: true
                                },
                            },
                            messages: {
                                doc_appr_desc: {
                                    required: "<?php echo e(__('Remarks is required')); ?>"
                                },
                            },
                            errorElement: 'span',
                            errorPlacement: function(error, element) {
                                error.addClass('invalid-feedback');
                                element.closest('.form-input').append(error);
                            },
                            highlight: function(element, errorClass, validClass) {
                                if (element.id !== "obs_date") {
                                    $(element).addClass('is-invalid');
                                }
                            },
                            unhighlight: function(element, errorClass, validClass) {
                                if (element.id !== "obs_date") {
                                    $(element).removeClass('is-invalid');
                                }
                            },
                            submitHandler: function(form) {
                                for (instance in CKEDITOR.instances) {
                                    CKEDITOR.instances[instance].updateElement();
                                }
                                form.submit();
                            },
                        });
                    });
                </script>
            <?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\document_management\manage_document\view.blade.php ENDPATH**/ ?>