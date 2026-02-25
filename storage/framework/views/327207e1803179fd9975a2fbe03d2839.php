<?php $__env->startSection('title', 'Safety Briefing Contractor PIC View'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/view')); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('style'); ?>
        <style>
            .require::after {
                content: ' *';
                color: red;
            }
        </style>
    <?php $__env->stopPush(); ?>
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
                            <li class="breadcrumb-item" aria-current="page">Learning Management</li>
                            <li class="breadcrumb-item" aria-current="page">Learning Form </li>
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing By Contractor PIC View
                            </li>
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
                                            <h5 class="card-title">Safety Briefing By Contractor PIC View</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="safety_brief_contractor_pic" novalidate method="POST"
                                    action="<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/edit/submit')); ?>"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="id"
                                                value="<?php echo e(encryptId($safetyBriefingByContractor->id)); ?>">
                                            <div
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> General Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_brief_auto_id" class="form-label ">Safety Briefing
                                                    Id</label>
                                                <p><?php echo e($safetyBriefingByContractor->safety_briefing_auto_id); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_company" class="form-label ">Company</label>
                                                <p><?php echo e($safetyBriefingByContractor->company_name); ?></p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="contractor_id" class="form-label ">Contractor ID</label>
                                                <p><?php echo e($safetyBriefingByContractor->contractor_id); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_pic" class="form-label ">Contractor
                                                    PIC</label>
                                                <p><?php echo e($safetyBriefingByContractor->contractor_pic); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_email" class="form-label ">Contractor PIC
                                                    Email ID</label>
                                                <p><?php echo e($safetyBriefingByContractor->contractor_pic_email); ?></p>
                                            </div>

                                            <div class="mt-5"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> Safety Briefing By Contractor PIC</h5>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="bu_id" class="form-label ">Business
                                                    Unit</label>
                                                <p><?php echo e(getBusinessUnit($safetyBriefingByContractor->business_unit)); ?></p>
                                                <input type="hidden" id="bu_id"
                                                    value="<?php echo e(encryptId($safetyBriefingByContractor->business_unit)); ?>">
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label ">Line</label>
                                                <p><?php echo e(getLineNamebyId($safetyBriefingByContractor->line_id)); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="typeContainer">
                                                <label class="form-label ">Type Name</label>
                                                <p><?php echo e(getTypeNamebyId($safetyBriefingByContractor->type_id)); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="subLocationContainer">
                                                <label class="form-label ">Sub Location Name</label>
                                                <p><?php echo e(getSubLocationName($safetyBriefingByContractor->sub_location_id)); ?>

                                                </p>
                                            </div>


                                            <div class="col-md-4 form-input" id="locationContainer">
                                                <label for="location_id" class="form-label ">Location</label>
                                                <p><?php echo e(getLocationName($safetyBriefingByContractor->location)); ?></p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="title_project_job_award" class="form-label ">Titile/Project of
                                                    Job Awarded</label>
                                                <p><?php echo e($safetyBriefingByContractor->title_project_job_awarded); ?></p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="no_of_workers" class="form-label ">No Of Workers
                                                    Participating Safety Briefing</label>
                                                <p><?php echo e($safetyBriefingByContractor->no_of_workers); ?></p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="start_date_time" class="form-label ">Start Date</label>
                                                <p><?php echo e(displayDateFormat($safetyBriefingByContractor->start_date)); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="end_date_time" class="form-label ">End Date</label>
                                                <p><?php echo e(displayDateFormat($safetyBriefingByContractor->end_date)); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <div class="col-md-12 form-input">
                                                    <label class="form-label ">Safety Briefing Type</label>
                                                </div>
                                                <div class="col-md-12">
                                                    <p><?php echo e(getSafetyBriefingType($safetyBriefingByContractor->safety_briefing_type)); ?>

                                                    </p>
                                                </div>
                                            </div>


                                            <div class="mt-5"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> Attachments</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="payment_receipt" class="form-label">Payment Receipt
                                                </label>
                                                <br>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($safetyBriefingByContractorPaymentReceiptUploads->file_path)): ?>
                                                    <a href="<?php echo e(asset('storage/' . $safetyBriefingByContractorPaymentReceiptUploads->file_path)); ?>"
                                                        target="_blank">
                                                        <?php echo e($safetyBriefingByContractorPaymentReceiptUploads->file_original_name ?? '-'); ?>

                                                    </a>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="letter_of_award_doc" class="form-label">Letter Of
                                                    Award</label>
                                                <br>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($safetyBriefingByContractorAwardUploads->file_path)): ?>
                                                    <a href="<?php echo e(asset('storage/' . $safetyBriefingByContractorAwardUploads->file_path)); ?>"
                                                        target="_blank">
                                                        <?php echo e($safetyBriefingByContractorAwardUploads->file_original_name ?? '-'); ?>

                                                    </a>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>



                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($safetyBriefingByContractor->contractor_pic_form_status > 1 && $safetyBriefingByContractor->contractor_pic_form_status < 3): ?>
                                                <div class="mt-5"
                                                    style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                    <h5> HSE Approval</h5>
                                                </div>

                                                <div class="col-md-4 form-input">
                                                    <div class="col-md-12 form-input">
                                                        <label class="form-label">Validity</label>
                                                    </div>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($safetyBriefingByContractor->validity == 6): ?>
                                                        <p><?php echo e($safetyBriefingByContractor->validity); ?> Months</p>
                                                    <?php elseif($safetyBriefingByContractor->validity == 12): ?>
                                                        <p><?php echo e($safetyBriefingByContractor->validity); ?> Months</p>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                    <div id="validity-error-container"></div>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['validity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <div class="text-danger"><?php echo e($message); ?></div>
                                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>



                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
    </div>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script>
        $(document).ready(function() {
            $("#bu_id").on("change", function() {
                let selectedValue = $(this).val();

                // Only show location if bu_id is NOT equal to 1
                if (selectedValue !== "<?php echo e(encryptId(1)); ?>") {
                    $("#locationContainer").removeClass("d-none");
                    $("#location_id").attr("required", true);
                    $("#lineContainer, #typeContainer, #subLocationContainer").addClass("d-none");
                } else {
                    $("#locationContainer").addClass("d-none");
                    $("#location_id").removeAttr("required");
                    $("#lineContainer, #typeContainer, #subLocationContainer").removeClass("d-none");
                }

                // Additional check for payment receipt visibility
                if (
                    selectedValue === "<?php echo e(encryptId(1)); ?>" ||
                    selectedValue === "<?php echo e(encryptId(2)); ?>"
                ) {
                    $("#payment_receipt_wrapper").removeClass("d-none");
                } else {
                    $("#payment_receipt_wrapper").addClass("d-none");
                }
            }).trigger("change");
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\safety_briefing_contractor_pic\view.blade.php ENDPATH**/ ?>