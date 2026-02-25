<?php $__env->startSection('title', 'View HIRA'); ?>
<?php $__env->startSection('content'); ?>

<?php
$user_id = Auth::id();
$userRoleId = getUserRoleId($user_id);
$role=Auth::user()->role;
$designation_id=Auth::user()->designation_id;

?>

<div class="main-content app-content">
    <div class="container-fluid">

        <!-- Breadcrumb -->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item">PTW Management</li>
                    <li class="breadcrumb-item active">HIRA View</li>
                </ol>
            </nav>
        </div>



        <div class="row">
            <div class="col">
                <div class="card mainCard">
                    <div class="card border-top border-0 border-4 border-primary">
                        <div class="card-body">

                            <!-- Header -->
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h5 class="card-title mb-0">HIRA View</h5>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('ptw/hira_list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                            <!-- HIRA DETAILS -->
                            <div class="card p-3 mt-3">
                                <div class="container-bg p-9">
                                    <b>HIRA DETAILS</b>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive table-bordered">
                                        <table class="table" style="width:100%; margin-bottom:0;">
                                            <tbody>
                                                <tr>
                                                    <td width="20%"><b>Permit Type</b></td>
                                                    <td width="5%" class="text-center">:</td>
                                                    <td width="25%">
                                                        <?php echo e(ALL_PERMIT_DROP[$hira->permit] ?? '-'); ?>

                                                    </td>

                                                    <td width="20%"><b>HIRA No</b></td>
                                                    <td width="5%" class="text-center">:</td>
                                                    <td width="25%">
                                                        <?php echo e($hira->hira ?? '-'); ?>

                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td><b>Description</b></td>
                                                    <td class="text-center">:</td>
                                                    <td colspan="4">
                                                        <?php echo e(strip_tags($hira->desc)); ?>

                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- IMAGE / DOCUMENT -->
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($hira->hira_image)): ?>
                            <div class="card p-3 mt-3">
                                <div class="container-bg p-9">
                                    <b>HIRA Image / Document</b>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <?php
                                        $filePath = asset($hira->hira_image);
                                        $ext = pathinfo($hira->hira_image, PATHINFO_EXTENSION);
                                        ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp'])): ?>
                                        <a data-fancybox="gallery" href="<?php echo e($filePath); ?>">
                                            <img src="<?php echo e($filePath); ?>"
                                                class="img-thumbnail"
                                                style="width:200px;height:150px;object-fit:cover;">
                                        </a>
                                        <?php else: ?>
                                        <a href="<?php echo e($filePath); ?>" target="_blank">
                                            <i class="fa fa-file-pdf text-danger"></i> View Document
                                        </a>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                            <!-- HIRA APPROVAL LOG DETAILS -->
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($gethirafinalApproval->isNotEmpty()): ?>
                            <div class="card p-3">
                                <div class="container-bg p-9">
                                    <b>HIRA Approval Log Details</b>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $gethirafinalApproval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finalapproval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="card-body p-0 <?php echo e($loop->first ? '' : 'mt-2'); ?>">
                                    <div class="table-responsive table-bordered">
                                        <table class="table mb-0" style="width:100%;">
                                            <tbody>

                                                <!-- STATUS -->
                                                <tr>
                                                    <td width="20%"><b>Status</b></td>
                                                    <td width="5%" class="text-center">:</td>
                                                    <td width="25%">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 1): ?>
                                                        <span class="badge bg-success">Approved</span>
                                                        <?php else: ?>
                                                        <span class="badge bg-danger">Rejected</span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </td>

                                                    <td width="20%"><b>Approved / Rejected Date & Time</b></td>
                                                    <td width="5%" class="text-center">:</td>
                                                    <td width="25%">
                                                        <?php echo e(Displaydatetimeformat($finalapproval->approver_report_dt)); ?>

                                                    </td>
                                                </tr>

                                                <!-- APPROVER -->
                                                <tr>
                                                    <td><b>Approved / Rejected By</b></td>
                                                    <td class="text-center">:</td>
                                                    <td>
                                                        <?php echo e(getUsername($finalapproval->approver_login_id)); ?>

                                                    </td>

                                                    <td><b>Approver Role</b></td>
                                                    <td class="text-center">:</td>
                                                    <td>
                                                        <?php echo e(getRoleName($finalapproval->approver_role_id) ?? '-'); ?>

                                                    </td>
                                                </tr>

                                                <!-- APPROVE REASON -->
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 1): ?>
                                                <tr>
                                                    <td><b>Approved Reason</b></td>
                                                    <td class="text-center">:</td>
                                                    <td colspan="4">
                                                        <?php echo e($finalapproval->fk_approver_app_desc); ?>

                                                    </td>
                                                </tr>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                <!-- REJECT REASON -->
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 2): ?>
                                                <tr>
                                                    <td><b>Rejected Reason</b></td>
                                                    <td class="text-center">:</td>
                                                    <td colspan="4">
                                                        <?php echo e($finalapproval->fk_approver_rej_desc); ?>

                                                    </td>
                                                </tr>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                            <form method="POST" action="<?php echo e(admin_url('ptw/hira/approve')); ?>">
                                <?php echo csrf_field(); ?>
                                <!-- HIRA APPROVAL -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                (isAdmin()
                                || in_array($user_type, PTWMASTPERMIS['view_ad'])
                                || in_array($user_type, PTWMASTPERMIS['approve']))
                                && $hira->approve_status == 0
                                ): ?>
                                <div class="card p-3 mt-3">
                                    <div class="container-bg p-9">
                                        <b>HIRA APPROVAL</b>
                                    </div>

                                    <div class="card-body">
                                        <div class="row">

                                            <div class="col-md-4">
                                                <label>Name</label>
                                                <input type="text"
                                                    class="form-control"
                                                    value="<?php echo e(getUsername($user_id)); ?>"
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Designation</label>
                                                <input type="text"
                                                    class="form-control"
                                                    value="<?php echo e(getDesignationname(getEmployeedesignationid($user_id))); ?>"
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Date and Time</label>
                                                <input type="text"
                                                    class="form-control"
                                                    value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                    readonly>
                                            </div>

                                            <div class="col-md-12 mt-3">
                                                <label>Reason <span class="text-danger">*</span></label>
                                                <textarea name="ptw_hsse_es_type_id"
                                                    class="form-control"
                                                    rows="4"
                                                    required
                                                    placeholder="Enter approval / rejection reason"></textarea>
                                            </div>
                                        </div>

                                        <!-- Hidden -->
                                        <input type="hidden" name="hira_id" value="<?php echo e($hira->id); ?>">
                                        <input type="hidden" name="approver_login_id" value="<?php echo e($user_id); ?>">
                                        <input type="hidden" name="approver_role_id" value="<?php echo e($role); ?>">
                                        <input type="hidden" name="approver_des_id" value="<?php echo e($designation_id); ?>">

                                        <input type="hidden" name="aisi_login_id" value="<?php echo e($hira->ptw_reporter_id); ?>" />
                                        <input type="hidden" name="aisi_role_id" value="<?php echo e($hira->ptw_reporter_type_id); ?>" />
                                        <input type="hidden" name="aisi_des_id" value="<?php echo e($hira->ptw_reporter_desg_id); ?>" />
                                        <input type="hidden" name="aisi_report_dt" value="<?php echo date('Y-m-d H:i:s'); ?>" />


                                        <div class="text-center mt-4">
                                            <button type="submit" name="approve" value="Approve" class="btn btn-success me-2">
                                                Approve
                                            </button>
                                            <button type="submit" name="reject" value="Reject" class="btn btn-danger">
                                                Reject
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>



                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\master\hira\view.blade.php ENDPATH**/ ?>