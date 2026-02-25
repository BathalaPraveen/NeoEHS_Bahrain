<?php $__env->startSection('title', 'Safety Briefing Contractor PIC Add'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/add')); ?>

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
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing By Contractor PIC Add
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
                                    action="<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/add/submit')); ?>"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            <?php echo csrf_field(); ?>

                                            <div
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> General Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_brief_auto_id" class="form-label require">Safety Briefing
                                                    Id</label>
                                                <input type="text" name="safety_brief_auto_id" class="form-control"
                                                    id="safety_brief_auto_id" value="<?php echo e(getsequence('safetyBriefingId')); ?>"
                                                    readonly required>
                                            </div>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(CheckUserRole(ROLE_SUPERADMIN)): ?>
                                                <div class="col-md-4 form-input">
                                                    <label for="contractor_company" class="form-label require">Company</label>
                                                    <select name="contractor_company" class="form-control select2" id="contractor_company" required>
                                                        <option value="" selected>Select Company</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $contract_companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e($company->company_name); ?>">
                                                            <?php echo e($company->company_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            <?php else: ?>
                                                <div class="col-md-4 form-input">
                                                    <label for="contractor_company"
                                                        class="form-label require">Company</label>
                                                    <input type="text" name="contractor_company" class="form-control"
                                                        id="contractor_company"
                                                        value="<?php echo e(getAuthLoginContractorCompany(Auth::id())->company_name); ?>"
                                                        readonly required>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                                            <div class="col-md-4 form-input">
                                                <label for="contractor_id" class="form-label require">Contractor ID</label>
                                                <input type="text" name="contractor_id" class="form-control"
                                                    id="contractor_id" value="<?php echo e(Auth::user()->emp_id); ?>" readonly required>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_pic" class="form-label require">Contractor
                                                    PIC</label>
                                                <input type="text" name="contractor_pic" class="form-control"
                                                    id="contractor_pic" value="<?php echo e(Auth::user()->name); ?>" readonly required>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_email" class="form-label require">Contractor PIC
                                                    Email ID</label>
                                                <input type="text" name="contractor_email" class="form-control"
                                                    id="contractor_email" value="<?php echo e(Auth::user()->email); ?>" readonly
                                                    required>
                                            </div>

                                            <div class="mt-5"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> Safety Briefing By Contractor PIC</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="bu_id" class="form-label require">Business Unit</label>
                                                <select name="bu_id" class="form-control select2" id="bu_id" required>
                                                    <option value="" selected>Select Business Unit</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $business_unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($bu->id)); ?>">
                                                            <?php echo e($bu->businees_unit_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['bu_id'];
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

                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="line_id" class="form-label require">Line</label>
                                                <select name="line_id" class="form-control select2" id="line_id" required>
                                                    <option value="" selected>Select Line</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lineData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($line->id)); ?>"><?php echo e($line->line_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['line_id'];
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
                                                    id="title_project_job_award" value="">
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="no_of_workers" class="form-label require">No Of Workers
                                                    Participating Safety Briefing</label>
                                                <select name="no_of_workers" class="form-control select2"
                                                    id="no_of_workers">
                                                    <option value="">Select Type</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 100; $i++): ?>
                                                        <option value="<?php echo e(encryptId($i)); ?>"> <?php echo e($i); ?>

                                                        </option>
                                                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="start_date_time" class="form-label require">Start Date</label>
                                                <div class="input-group">
                                                    <input type="text" name="start_date_time" class="form-control"
                                                        id="start_date_time" value="" required>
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
                                                        id="end_date_time" value="" required>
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
                                                    <label class="form-label require">Safety Briefing
                                                        Type</label>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check-inline">
                                                        <input class="safety_brief_type" type="radio"
                                                            value="<?php echo e(encryptId(1)); ?>" id="online"
                                                            name="safety_brief_type">
                                                        <label class="" for="online">
                                                            Online
                                                        </label>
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

                                            <div class="col-md-4 form-input d-none" id="payment_receipt_wrapper">
                                                <label for="payment_receipt" class="form-label">Payment Receipt (Max: 5MB
                                                    only)</label>
                                                <input type="file" name="payment_receipt" id="payment_receipt"
                                                    class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                                    data-msg-accept="Accepts PDF, Word, or Excel files only"
                                                    data-rule-required="true"
                                                    data-msg-required="Please upload a valid file"
                                                    onchange="validateFileType(this)">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="letter_of_award_doc" class="form-label">Letter Of Award (Max:
                                                    5MB
                                                    only)</label>
                                                <input type="file" name="letter_of_award_doc" id="letter_of_award_doc"
                                                    class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                                    data-msg-accept="Accepts PDF, Word, or Excel files only"
                                                    data-rule-required="true"
                                                    data-msg-required="Please upload a valid file"
                                                    onchange="validateFileType(this)">
                                            </div>

                                        </div>
                                    </div>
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


            let startDate = null;
            let endDate = null;

            // Initialize end date picker first so we can reference it
            let endDatePicker = flatpickr("#end_date_time", {
                // enableTime: true,
                dateFormat: "d-m-Y",
                time_24hr: true,
                minDate: "today",
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length > 0) {
                        endDate = selectedDates[0];
                        if (startDate && endDate < startDate) {
                            instance.clear();
                            endDate = null;
                            alert("End date must be after start date");
                        }
                    }
                }
            });

            // Initialize start date picker
            let startDatePicker = flatpickr("#start_date_time", {
                // enableTime: true,
                dateFormat: "d-m-Y",
                time_24hr: true,
                minDate: "today",
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length > 0) {
                        startDate = selectedDates[0];
                        // Update end date min date
                        endDatePicker.set('minDate', startDate);

                        // Clear end date if it's before new start date
                        if (endDate && startDate > endDate) {
                            endDatePicker.clear();
                            endDate = null;
                        }
                    }
                }
            });


            $.validator.addMethod("dateNotInPast", function(value, element) {
                if (!value) return true;
                let inputDate = flatpickr.parseDate(value, "d-m-Y H:i");
                let today = new Date();
                today.setHours(0, 0, 0, 0);
                inputDate.setSeconds(0, 0);
                return inputDate >= today;
            }, "Date cannot be in the past");

            $.validator.addMethod("endDateAfterStart", function(value, element) {
                if (!value) return true;
                let startDateVal = $("#start_date_time").val();
                if (!startDateVal) return true;

                let startDate = flatpickr.parseDate(startDateVal, "d-m-Y H:i");
                let endDate = flatpickr.parseDate(value, "d-m-Y H:i");
                startDate.setSeconds(0, 0);
                endDate.setSeconds(0, 0);
                return endDate > startDate;
            }, "End date must be after start date");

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
                        required: true,
                    },
                    location_id: {
                        required: function() {
                            let buId = $("#bu_id").val();
                            return buId !== "<?php echo e(encryptId(1)); ?>";
                        }
                    },
                    type_id: {
                        required: function() {
                            let buId = $("#bu_id").val();
                            return buId === "<?php echo e(encryptId(1)); ?>";
                        }
                    },
                    sub_location_name: {
                        required: function() {
                            let buId = $('#bu_id').val();
                            return buId === "<?php echo e(encryptId(1)); ?>";
                        }
                    },
                    no_of_workers: {
                        required: true,
                    },
                    safety_brief_type: {
                        required: true,
                    },
                    payment_receipt: {
                        required: function() {
                            let buId = $("#bu_id").val();
                            return buId === "<?php echo e(encryptId(1)); ?>" || buId === "<?php echo e(encryptId(2)); ?>";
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
                        required: "Letter Of Award Attachment is required.",
                    },
                    location_id: {
                        required: "Location is required.",
                    },
                    type_id: {
                        required: "Type is required.",
                    },
                    sub_location_name: {
                        required: "Sub Location is required.",
                    },
                    no_of_workers: {
                        required: "No of Workers is required.",
                    },
                    safety_brief_type: {
                        required: "Safety Brief Type is required.",
                    },
                    payment_receipt: {
                        required: "Payment Receipt Attachment is required.",
                    },
                    start_date_time: {
                        required: "Start date is required",
                        dateNotInPast: "Start date cannot be in the past"
                    },
                    end_date_time: {
                        required: "End date is required",
                        dateNotInPast: "End date cannot be in the past",
                        endDateAfterStart: "End date must be after start date"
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

        $(document).ready(function() {
            $("#bu_id").on('change', function() {
                let selectedValue = $(this).val();
                if (selectedValue === "<?php echo e(encryptId(1)); ?>" || selectedValue === "<?php echo e(encryptId(2)); ?>") {
                    $("#payment_receipt_wrapper").removeClass("d-none");
                } else {
                    $("#payment_receipt_wrapper").addClass("d-none");
                }
            })
        });

        $(document).ready(function() {
            $("#bu_id").on("change", function() {
                let bu_id = $(this).val();

                if (bu_id) {
                    $.ajax({
                        url: '<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/get-location')); ?>',
                        type: "GET",
                        data: {
                            bu_id: bu_id
                        },
                        success: function(response) {
                            $("#location_id").empty().append(
                                '<option value="" selected>Select Location</option>'
                            );

                            if (response.locations && response.locations.length > 0) {
                                $.each(response.locations, function(index, location) {
                                    $("#location_id").append(
                                        `<option value="${location.id}">${location.location_name}</option>`
                                    );
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });


        $(document).on('change', '#line_id', function() {
            var lineId = $(this).val();
            if (lineId) {
                $.ajax({
                    url: '<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/type-list')); ?>/' +
                        lineId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#type_id').empty().append('<option value="">Select Type Name</option>');
                        $.each(data, function(key, value) {
                            $('#type_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#type_id').trigger('change.');
                    },
                });
            } else {
                $('#type_id').empty().append('<option value="">Select Type Name</option>');
                $('#type_id').trigger('change.');
            }
        });



        $(document).on('change', '#type_id', function() {
            var type_id = $(this).val();
            if (type_id) {
                $.ajax({
                    url: '<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/sub-location')); ?>/' +
                        type_id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#sub_location_name').empty().append(
                            '<option value="">Select Sub Location Name</option>');
                        $.each(data, function(key, value) {
                            $('#sub_location_name').append('<option value="' + value.id + '">' +
                                value.sub_location_name + '</option>');
                        });
                    }
                });
            } else {
                $('#sub_location_name').empty().append('<option value="">Select Sub Location Name</option>');
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\safety_briefing_contractor_pic\add.blade.php ENDPATH**/ ?>