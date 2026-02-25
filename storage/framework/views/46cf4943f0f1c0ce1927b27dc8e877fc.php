<?php $__env->startSection('title', 'Safety Briefing Contractor PIC Edit'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/edit')); ?>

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
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing By Contractor PIC Edit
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
                                            <h5 class="card-title">Safety Briefing By Contractor PIC Add</h5>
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
                                            <input type="hidden" name="pic_current_status"
                                                value="<?php echo e($pic_currect_status->contractor_pic_form_status); ?>">

                                            <div
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> General Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_brief_auto_id" class="form-label require">Safety Briefing
                                                    Id</label>
                                                <input type="text" name="safety_brief_auto_id" class="form-control"
                                                    id="safety_brief_auto_id"
                                                    value="<?php echo e($safetyBriefingByContractor->safety_briefing_auto_id); ?>"
                                                    readonly required>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_company" class="form-label require">Company</label>
                                                <input type="text" name="contractor_company" class="form-control"
                                                    id="contractor_company"
                                                    value="<?php echo e($safetyBriefingByContractor->company_name); ?>" readonly
                                                    required>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="contractor_id" class="form-label require">Contractor ID</label>
                                                <input type="text" name="contractor_id" class="form-control"
                                                    id="contractor_id"
                                                    value="<?php echo e($safetyBriefingByContractor->contractor_id); ?>" readonly
                                                    required>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_pic" class="form-label require">Contractor
                                                    PIC</label>
                                                <input type="text" name="contractor_pic" class="form-control"
                                                    id="contractor_pic"
                                                    value="<?php echo e($safetyBriefingByContractor->contractor_pic); ?>" readonly
                                                    required>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_email" class="form-label require">Contractor PIC
                                                    Email ID</label>
                                                <input type="text" name="contractor_email" class="form-control"
                                                    id="contractor_email"
                                                    value="<?php echo e($safetyBriefingByContractor->contractor_pic_email); ?>" readonly
                                                    required>
                                            </div>

                                            <div class="mt-5"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> Safety Briefing By Contractor PIC</h5>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="bu_id" class="form-label ">Business
                                                    Unit</label>
                                                <select name="bu_id" id="bu_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Business Unit</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $business_units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $business_unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($business_unit->id)); ?>"
                                                            <?php if($business_unit->id == $safetyBriefingByContractor->business_unit): ?> selected <?php endif; ?>>
                                                            <?php echo e(getBusinessUnit($business_unit->id)); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label require">Line</label>
                                                <select name="safety_brief_line_id" class="form-control select2"
                                                    id="safety_brief_line_id" required>
                                                    <option value="" selected>Select Line</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($line->id)); ?>"
                                                            <?php if($line->id == $safetyBriefingByContractor->line_id): ?> selected <?php endif; ?>>
                                                            <?php echo e(getLineNamebyId($line->id)); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="typeContainer">
                                                <label class="form-label require">Type Name</label>
                                                <select name="type_id" id="type_id" class="form-control select2">
                                                    <option value="">Select Type Name</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="subLocationContainer">
                                                <label class="form-label require">Sub Location Name</label>
                                                <select name="sub_location_name" id="sub_location_name"
                                                    class="form-control select2">
                                                    <option value="">Select Sub Location Name</option>
                                                </select>
                                            </div>


                                            <div class="col-md-4 form-input" id="locationContainer">
                                                <label for="location_id" class="form-label require">Location</label>
                                                <select name="location_id" class="form-control select2" id="location_id">
                                                    <option value="" selected>Select Location</option>
                                                </select>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['location_id'];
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


                                            <div class="col-md-4 form-input">
                                                <label for="title_project_job_award"
                                                    class="form-label require">Titile/Project of Job Awarded</label>
                                                <input type="text" name="title_project_job_award" class="form-control"
                                                    id="title_project_job_award"
                                                    value="<?php echo e($safetyBriefingByContractor->title_project_job_awarded); ?>">
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="no_of_workers" class="form-label require">No Of Workers
                                                    Participating Safety Briefing</label>
                                                <select name="no_of_workers" class="form-control select2"
                                                    id="no_of_workers">
                                                    <option value="">Select Type</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 100; $i++): ?>
                                                        <option value="<?php echo e(encryptId($i)); ?>"
                                                            <?php echo e($safetyBriefingByContractor->no_of_workers == $i ? 'selected' : ''); ?>>
                                                            <?php echo e($i); ?>

                                                        </option>
                                                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </select>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="start_date_time" class="form-label require">Start Date</label>
                                                <div class="input-group">
                                                    <input type="text" name="start_date_time" class="form-control"
                                                        id="start_date_time"
                                                        value="<?php echo e($safetyBriefingByContractor->start_date); ?>" required>
                                                    <span class="input-group-text">
                                                        <i class="fa fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['start_date_time'];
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

                                            <div class="col-md-4 form-input">
                                                <label for="end_date_time" class="form-label require">End Date</label>
                                                <div class="input-group">
                                                    <input type="text" name="end_date_time" class="form-control"
                                                        id="end_date_time"
                                                        value="<?php echo e($safetyBriefingByContractor->end_date); ?>" required>
                                                    <span class="input-group-text">
                                                        <i class="fa fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['end_date_time'];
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

                                            <div class="col-md-4 form-input">
                                                <div class="col-md-12 form-input">
                                                    <label class="form-label require">Safety Briefing Type</label>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check-inline">
                                                        <input class="safety_brief_type" type="radio"
                                                            value="<?php echo e(encryptId(1)); ?>" id="online"
                                                            name="safety_brief_type"
                                                            <?php echo e($safetyBriefingByContractor->safety_briefing_type == 1 ? 'checked' : ''); ?>>
                                                        <label for="online">Online</label>
                                                    </div>
                                                    
                                                </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['safety_brief_type'];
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


                                            <div class="mt-5"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> Attachments</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="payment_receipt" class="form-label">Payment Receipt (Max: 5MB
                                                    only)</label>
                                                <br>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($safetyBriefingByContractorPaymentReceiptUploads->file_path)): ?>
                                                    <a href="<?php echo e(asset($safetyBriefingByContractorPaymentReceiptUploads->file_path)); ?>"
                                                        target="_blank" id="existing-file-payment">
                                                        <?php echo e($safetyBriefingByContractorPaymentReceiptUploads->file_original_name); ?>

                                                    </a>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <input type="file" name="payment_receipt" id="payment_receipt"
                                                    class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                                    data-msg-accept="Accepts PDF, Word, or Excel files only"
                                                    data-rule-required="true"
                                                    data-msg-required="Please upload a valid file"
                                                    onchange="validateFileType(this)">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="letter_of_award_doc" class="form-label">Letter Of Award (Max:
                                                    5MB only)</label>
                                                <br>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($safetyBriefingByContractorAwardUploads->file_path)): ?>
                                                    <a href="<?php echo e(asset($safetyBriefingByContractorAwardUploads->file_path)); ?>"
                                                        target="_blank" id="existing-file-award">
                                                        <?php echo e($safetyBriefingByContractorAwardUploads->file_original_name); ?>

                                                    </a>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <input type="file" name="letter_of_award_doc" id="letter_of_award_doc"
                                                    class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                                    data-msg-accept="Accepts PDF, Word, or Excel files only"
                                                    data-rule-required="true"
                                                    data-msg-required="Please upload a valid file"
                                                    onchange="validateFileType(this)">
                                            </div>


                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pic_currect_status->contractor_pic_form_status == HSE_REJECT): ?>
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mt-2 mb-3 text-end">
                                                <input type="hidden" name="action" value="approve">
                                                <hr>
                                                <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve(['class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-reset'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonReset::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $attributes = $__attributesOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__attributesOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $component = $__componentOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__componentOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
                                                <?php if (isset($component)) { $__componentOriginal5053602e942fe0245ededc7a0b050cd1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5053602e942fe0245ededc7a0b050cd1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button-resubmit','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-resubmit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5053602e942fe0245ededc7a0b050cd1)): ?>
<?php $attributes = $__attributesOriginal5053602e942fe0245ededc7a0b050cd1; ?>
<?php unset($__attributesOriginal5053602e942fe0245ededc7a0b050cd1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5053602e942fe0245ededc7a0b050cd1)): ?>
<?php $component = $__componentOriginal5053602e942fe0245ededc7a0b050cd1; ?>
<?php unset($__componentOriginal5053602e942fe0245ededc7a0b050cd1); ?>
<?php endif; ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mt-2 mb-3 text-end">
                                                <hr>
                                                <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve(['class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-reset'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonReset::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $attributes = $__attributesOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__attributesOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $component = $__componentOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__componentOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
                                                <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $attributes = $__attributesOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $component = $__componentOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__componentOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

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
    <script type="text/javascript" nonce="projectcab">
        function validateFileType(input) {
            const maxSize = 20 * 1024 * 1024; // 20 MB
            const parentDiv = input.closest(".fileinput");
            const errorMsg = parentDiv ? parentDiv.querySelector(".fileError") : null;
            const file = input.files[0];

            if (file) {
                const allowedTypes = [
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                ];

                const allowedExtensions = ['.pdf', '.doc', '.docx', '.xls', '.xlsx'];

                const isAllowedType = allowedTypes.includes(file.type);
                const hasAllowedExtension = allowedExtensions.some(ext => file.name.toLowerCase().endsWith(ext));
                const isTooLarge = file.size > maxSize;

                if (!(isAllowedType || hasAllowedExtension)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File Type',
                        text: 'Please upload a PDF, Word, or Excel file!',
                        confirmButtonText: 'Okay'
                    });
                    input.value = "";
                    if (errorMsg) errorMsg.classList.remove("d-none");
                } else if (isTooLarge) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Too Large',
                        text: 'File must be less than 20 MB.',
                        confirmButtonText: 'Okay'
                    });
                    input.value = "";
                    if (errorMsg) errorMsg.classList.remove("d-none");
                } else {
                    if (errorMsg) errorMsg.classList.add("d-none");
                }
            }
        }


        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });

            flatpickr("#start_date_time", {
                enableTime: true,
                dateFormat: "d-m-Y",
                time_24hr: true,
                onChange: function(selectedDates, dateStr, instance) {
                    instance.close();
                }
            });
            flatpickr("#end_date_time", {
                enableTime: true,
                dateFormat: "d-m-Y",
                time_24hr: true,
                onChange: function(selectedDates, dateStr, instance) {
                    instance.close();
                }
            });


            $('#payment_receipt').on('change', function() {
                if (this.files.length > 0) {
                    $('#existing-file-payment').hide()
                }
            });

            $('#letter_of_award_doc').on('change', function() {
                if (this.files.length > 0) {
                    $('#existing-file-award').hide()
                }
            });

            $.validator.addMethod("customAlphaNum", function(value, element) {
                return this.optional(element) || /^[a-zA-Z0-9\-_'"() ]{3,100}$/.test(value);
            }, "Must be alphanumeric and accept ( -, _, ‘, “, () ). Min 3, Max 100 characters.");

            $('#safety_brief_contractor_pic').validate({
                rules: {
                    title_project_job_award: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        customAlphaNum: true
                    },
                    pic_first_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        customAlphaNum: true
                    },
                    pic_last_name: {
                        required: true,
                        minlength: 1,
                        maxlength: 100,
                        customAlphaNum: true
                    },
                    letter_of_award_doc: {
                        required: function() {
                            return $('#existing-file-award').length === 0;
                        }
                    },
                    payment_receipt: {
                        required: function() {
                            return $('#existing-file-payment').length === 0;
                        }
                    }
                },
                messages: {
                    title_project_job_award: {
                        required: "Title/Project of job awarded is required.",
                        minlength: "Title/Project of job awarded must be at least 3 characters.",
                        maxlength: "Title/Project of job awarded cannot exceed 100 characters."
                    },
                    pic_first_name: {
                        required: "PIC Name is required.",
                        minlength: "PIC Name must be at least 3 characters.",
                        maxlength: "PIC Name cannot exceed 100 characters."
                    },
                    pic_last_name: {
                        required: "PIC Name is required.",
                        minlength: "PIC Name must be at least 1 characters.",
                        maxlength: "PIC Name cannot exceed 100 characters."
                    },
                    letter_of_award_doc: {
                        required: "Letter Of Award Attachment is required."
                    },
                    payment_receipt: {
                        required: "Payment Receipt Attachment is required."
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    console.log('Form is valid, submitting...');
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    console.log("Validation failed", validator.errorList);
                }
            });
        });


        $(document).ready(function() {
            $("#bu_id").on("change", function() {
                let selectedValue = $(this).val();
                if (selectedValue === "<?php echo e(encryptId(1)); ?>") {
                    $("#locationContainer").addClass("d-none");
                    $("#location_id").removeAttr("required")
                    $("#lineContainer, #typeContainer, #subLocationContainer")
                        .removeClass("d-none");
                } else {
                    $("#locationContainer").removeClass("d-none");
                    $("#lineContainer, #typeContainer, #subLocationContainer")
                        .addClass("d-none");
                }
            }).trigger("change");
        });
    </script>

    <script>
        $(document).ready(function() {
            let sub_loca_id = '<?php echo e(encryptId($safetyBriefingByContractor->sub_location_id)); ?>';
            let type_id = "<?php echo e(encryptId($safetyBriefingByContractor->type_id)); ?>";

            function loadTypeData() {
                let safety_brief_line_id = $("#safety_brief_line_id").val();
                let type_id = '<?php echo e(encryptId($safetyBriefingByContractor->type_id)); ?>';
                let type_dropdown_id = $("#type_id");

                if (safety_brief_line_id) {
                    $.ajax({
                        url: '<?php echo e(url('learning-management/safety-briefing-material/type-list')); ?>/' +
                            safety_brief_line_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            type_dropdown_id.empty().append(
                                '<option value="" selected>Select Type Name</option>');
                            if (response && response.length > 0) {
                                $.each(response, function(index, type) {
                                    let selected = type.id == type_id ? "selected" : "";
                                    type_dropdown_id.append(
                                        `<option value="${type.id}" ${selected}>${type.name}</option>`
                                    );
                                });
                            }
                            $("#typeContainer").removeClass('d-none');
                            $("#sub_location_name").empty().append(
                                '<option value="" selected>Select Sub Location Name</option>'
                            );
                        },
                        error: function(xhr) {
                            console.error("Error loading types:", xhr.responseText);
                        }
                    });
                }
            }


            function loadSubLocationData(type_id) {
                let sub_location_id = <?php echo json_encode($safetyBriefingByContractor->sub_location_id, 15, 512) ?>;

                if (type_id) {
                    $.ajax({
                        url: '<?php echo e(url('learning-management/safety-briefing-material/sub-location')); ?>/' +
                            type_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            let $subLocationDropdown = $("#sub_location_name");
                            $subLocationDropdown.empty().append(
                                '<option value=""  selected>Select Sub Location Name</option>'
                            );

                            if (response && response.length > 0) {
                                $.each(response, function(index, subLocation) {
                                    let selected = subLocation.id == sub_location_id ?
                                        "selected" : "";
                                    $subLocationDropdown.append(
                                        `<option value="${subLocation.id}" ${selected}>${subLocation.sub_location_name}</option>`
                                    );
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error("Error loading sub locations:", xhr.responseText);
                        }
                    });
                }
            }



            $(document).ready(function() {
                let bu_id = $("#bu_id").val();
                let locationId = '<?php echo e($safetyBriefingByContractor->location_id); ?>';

                function fetchLocations(selectedBuId, selectedLocationId = '') {
                    if (selectedBuId) {
                        $.ajax({
                            url: '<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/get-location')); ?>',
                            type: "GET",
                            data: {
                                bu_id: selectedBuId
                            },
                            success: function(response) {
                                $("#location_id").empty().append(
                                    '<option value="" selected>Select Location</option>');

                                if (response.locations && response.locations.length > 0) {
                                    $.each(response.locations, function(index, location) {
                                        let selected = location.id ==
                                            selectedLocationId ? 'selected' : '';
                                        $("#location_id").append(
                                            `<option value="${location.id}" ${selected}>${location.location_name}</option>`
                                        );
                                    });
                                }
                            },
                            error: function(xhr) {
                                console.error(xhr.responseText);
                            }
                        });
                    }
                }

                // On change trigger
                $("#bu_id").on("change", function() {
                    let bu_id = $(this).val();
                    fetchLocations(bu_id);
                });

                // Trigger on page load if bu_id exists (edit mode)
                if (bu_id) {
                    fetchLocations(bu_id, locationId);
                }
            });



            $("#safety_brief_line_id").on("change", function() {
                loadTypeData();
                loadSubLocationData(type_id);
            });

            $("#type_id").on("change", function() {
                let type_id = $(this).val();
                if (type_id) {
                    loadSubLocationData(type_id);
                }
            });



            if ($('#safety_brief_line_id').val()) {
                $('#safety_brief_line_id').trigger('change');
            }

            if ($('#type_id').val()) {
                $('#type_id').trigger('change');
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\safety_briefing_contractor_pic\edit.blade.php ENDPATH**/ ?>