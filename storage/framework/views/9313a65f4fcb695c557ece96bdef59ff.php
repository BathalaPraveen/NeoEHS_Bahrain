<?php $__env->startSection('title', 'View Policy Details'); ?>
<?php $__env->startSection('pageurl', admin_url('policy/policylist/view')); ?>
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
                            <li class="breadcrumb-item">Policy Management</li>
                            <li class="breadcrumb-item"><a href="<?php echo e(admin_url('policy/policylist')); ?>"
                                    class="">Policy</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Policy View</li>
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
                                            <h5 class="card-title">View Policy Details</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('policy/policylist')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <?php
                                    $url = '';
                                    if (isset($PolicyData)) {
                                        if ($PolicyData->operational_status == 1) {
                                            $url = 'policy/policylist/report/submit';
                                        }
                                    }
                                    $Permission = PERMIS;
                                ?>
                               <form method="POST" id="policy_form"
                                    action="<?php echo e(admin_url($url)); ?>" enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <div class="card">
                                        <div class="card-body ">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Operating Management Details</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Company Name</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getCompanyname(isset($PolicyData->company_id) ? $PolicyData->company_id : '-')); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Location Name</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getLocationname(isset($PolicyData->location_id) ? $PolicyData->location_id : '-')); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Unit
                                                                                    Name</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUnitname(isset($PolicyData->unit_id) ? $PolicyData->unit_id : '-')); ?>

                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Department Name</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getDepartment(isset($PolicyData->department_id) ? $PolicyData->department_id : '-')); ?>

                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Policy Details</b>
                                                        </div>
                                                        <input type="hidden" name="mainid" id="mainid"
                                                            value="<?php echo e($PolicyData->id); ?>">
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy ID</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e($PolicyData->unique_id); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy Name</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e($PolicyData->policy_name ?: '-'); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy Type</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getpolicytype($PolicyData->policy_type) ?: '-'); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy
                                                                                    Date</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e($PolicyData->policy_date ?: '-'); ?>

                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>category</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e(getpolcat($PolicyData->category) ?: '-'); ?>

                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy Description</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e(strip_tags($PolicyData->policy_des) ?: '-'); ?>

                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Description</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e(strip_tags($PolicyData->newpolicy) ?: '-'); ?>

                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($VersionData->isNotEmpty()): ?>
                                                            <div class="mt-4">
                                                                <div class="container-bg p-9 mb-2">
                                                                    <b>Policy Versions</b>
                                                                </div>
                                                                <div class="table-responsive">
                                                                    <table
                                                                        class="table table-bordered align-middle text-center">
                                                                        <thead class="table-light">
                                                                            <tr>
                                                                                <th style="width: 20%">File</th>
                                                                                <th style="width: 15%">Version</th>
                                                                                <th style="width: 35%">Description</th>
                                                                                <th style="width: 15%">Uploaded On</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $VersionData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $version): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                <?php
                                                                                    $filePath = !empty(
                                                                                        $version->policy_versi_file_path
                                                                                    )
                                                                                        ? asset(
                                                                                            $version->policy_versi_file_path,
                                                                                        )
                                                                                        : null;
                                                                                    $ext = strtolower(
                                                                                        $version->policy_versi_file_ext ??
                                                                                            '',
                                                                                    );
                                                                                    $isImage = in_array($ext, [
                                                                                        'jpg',
                                                                                        'jpeg',
                                                                                        'png',
                                                                                        'gif',
                                                                                        'webp',
                                                                                        'jfif',
                                                                                    ]);
                                                                                    $isPdf = $ext === 'pdf';
                                                                                ?>
                                                                                <tr>
                                                                                    <td>
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filePath && $isImage): ?>
                                                                                            <a data-fancybox="versions"
                                                                                                href="<?php echo e($filePath); ?>">
                                                                                                <img src="<?php echo e($filePath); ?>"
                                                                                                    style="max-width:120px; max-height:80px; object-fit:contain;"
                                                                                                    class="img-thumbnail">
                                                                                            </a>
                                                                                            <?php elseif($filePath && $isPdf): ?>
                                                                                            <a href="<?php echo e($filePath); ?>"
                                                                                                target="_blank"
                                                                                                class="btn btn-sm btn-info">
                                                                                                View PDF
                                                                                            </a>
                                                                                        <?php else: ?>
                                                                                            <img src="<?php echo e(asset('assets/images/photo.png')); ?>"
                                                                                                style="max-width:120px; max-height:80px;"
                                                                                                class="img-thumbnail">
                                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                    </td>
                                                                                    <td>
                                                                                        <?php echo e(getpolversion($version->version) ?? '-'); ?>

                                                                                    </td>
                                                                                    <td class="text-start">
                                                                                        <?php echo e($version->version_desc ?: '-'); ?>

                                                                                    </td>
                                                                                    <td>
                                                                                        <?php echo e(DBdateformat($version->created_at)); ?>

                                                                                    </td>
                                                                                </tr>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($referenceimage->isNotEmpty()): ?>
                                                            <div class="mt-4">
                                                                <div class="container-bg p-9">
                                                                    <b>Reference Images</b>
                                                                </div>
                                                                <div class="row g-3">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $referenceimage; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $images): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <?php
                                                                            $fileFullpath = !empty(
                                                                                $images->policy_ref_file_path
                                                                            )
                                                                                ? asset($images->policy_ref_file_path)
                                                                                : null;
                                                                            $extension = strtolower(
                                                                                $images->policy_ref_file_ext ?? '',
                                                                            );
                                                                        ?>
                                                                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                                                            <div
                                                                                class="border rounded p-2 text-center h-100 bg-light d-flex align-items-center justify-content-center">
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($fileFullpath && in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'])): ?>
                                                                                    <a data-fancybox="gallery"
                                                                                        href="<?php echo e($fileFullpath); ?>">
                                                                                        <img src="<?php echo e($fileFullpath); ?>"
                                                                                            class="img-fluid"
                                                                                            style="max-height:150px; object-fit:contain;"
                                                                                            alt="Machine Image">
                                                                                    </a>
                                                                                <?php else: ?>
                                                                                    <img src="<?php echo e(asset('assets/images/photo.png')); ?>"
                                                                                        class="img-fluid"
                                                                                        style="max-height:150px;"
                                                                                        alt="No Image">
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </div>
                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        (in_array((int) $user_type, $Permission['approve']) || in_array((int) $user_type, $Permission['view_supadmin'])) &&
                                                            $PolicyData->operational_status == 1): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b> Approve Details</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="<?php echo e(getUsername($user_id)); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Designation</label>
                                                                            <input type="text" readonly
                                                                                name="desg_name" id='desg_name'
                                                                                class="form-control"
                                                                                value="<?php echo e(getDesignationname($user->designation_id)); ?>">
                                                                        </div>
                                                                        <input type="hidden" name="desg_id"
                                                                            id="desg_id"
                                                                            value="<?php echo e($user->designation_id); ?>">
                                                                        <input type="hidden" name="role"
                                                                            id="role" value="<?php echo e($user_type); ?>">
                                                                        <input type="hidden" name="reported_by"
                                                                            id="reported_by" value="<?php echo e($user_id); ?>">
                                                                        <input type="hidden" name="scheduled_by"
                                                                            id="scheduled_by"
                                                                            value="<?php echo e($PolicyData->reported_by); ?>">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Date and
                                                                                Time</label>
                                                                            <input type="text" id="planthd_so_datetime"
                                                                                name="planthd_so_datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                id="datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Reason</label>
                                                                            <textarea id="approve_des" class="form-control" name='approve_des' rows="4" cols="4"></textarea>
                                                                            <span class="text-danger approve_des"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success "
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger "
                                                                        name="reject" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            $(document).on('submit', '#policy_form', function(e) {
                e.preventDefault();
            });
            $('#policy_form').validate({
                rules: {
                    approve_des: {
                        required: true,
                    },
                },
                messages: {
                    approve_des: {
                        required: "Reason is required",
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    if ($(form).valid()) {
                        form
                            .submit();
                    }
                    return false;
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\policy_management\policy\view.blade.php ENDPATH**/ ?>