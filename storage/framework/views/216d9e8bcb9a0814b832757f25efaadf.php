<?php $__env->startSection('title', 'Legal Register Dashboard'); ?>
<?php $__env->startSection('pageurl', admin_url('legal-register/legal-register-act /dashboard')); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('style'); ?>
        <style>
            .page {
                min-height: 0 !important;
            }

            .row {
                --bs-gutter-x: 2rem !important;
            }

            .me-2 {
                margin-right: 1rem !important;
            }

            .card {
                margin-block-end: 0.5rem !important;
            }

            .card-dashboard .card-body {
                padding: 25px;
            }



            .count-value {
                font-size: 24px;
            }

            .mb-0 {
                font-size: 18px;
            }

            .widgets-icons {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                border-radius: 50%;
            }

            .widgets-icons i {
                font-size: 40px;
            }

            .card-dashboard-1,
            .card-dashboard-2,
            .card-dashboard-3,
            .card-dashboard-4,
            .card-dashboard-5,
            .card-dashboard-6,
            .card-dashboard-7 {
                height: 100px;
                min-height: 120px;
                max-height: 120px;
                overflow: hidden;
                background: white;
            }

            .custom-shadow {
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.6) !important;
            }
        </style>
    <?php $__env->stopPush(); ?>

    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- Breadcrumb Section -->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="card-body">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card">
                <div class="card mainCard">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title">Legal Register Dashboard</h5>
                        <div class="ms-auto">
                            <?php if (isset($component)) { $__componentOriginal5a54bbd74bc33de364555fd11507ba2d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a54bbd74bc33de364555fd11507ba2d = $attributes; } ?>
<?php $component = App\View\Components\ButtonFilter::resolve(['dataId' => '','class' => 'search me-1','href' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonFilter::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a54bbd74bc33de364555fd11507ba2d)): ?>
<?php $attributes = $__attributesOriginal5a54bbd74bc33de364555fd11507ba2d; ?>
<?php unset($__attributesOriginal5a54bbd74bc33de364555fd11507ba2d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a54bbd74bc33de364555fd11507ba2d)): ?>
<?php $component = $__componentOriginal5a54bbd74bc33de364555fd11507ba2d; ?>
<?php unset($__componentOriginal5a54bbd74bc33de364555fd11507ba2d); ?>
<?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-2">
                    <div id="search" class="collapse">
                        <form action="" id="formsearch">
                            <div class="card-body">
                                <div class="col-md-12">
                                    <div class="row">

                                        <div class="col-md-3 form-input mb-3">
                                            <label for="act_name_id" class="form-label">Legal Register Act Name</label>
                                            <select name="act_name_id" class="form-control select2" id="act_name_id">
                                                <option value="" selected>Select Act Name</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legal_register_act_name; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($act_name->act_master_id)); ?>">
                                                        <?php echo e($act_name->act_form_name); ?>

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

                                        <div class="col-md-3 form-input mb-3">
                                            <label for="bu_id" class="form-label">Business Unit</label>
                                            <select name="bu_id" class="form-control select2" id="bu_id">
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

                                        <div class="col-md-3 form-input mb-3 d-none" id="lineContainer">
                                            <label for="line_id" class="form-label">Line</label>
                                            <select name="line_id" class="form-control select2" id="line_id">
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

                                        <div class="col-md-3 form-input mb-3 d-none" id="typeContainer">
                                            <label class="form-label">Type</label>
                                            <select name="type_id" id="type_id" class="form-control select2">
                                                <option value="">Select Type</option>
                                            </select>
                                        </div>




                                        <div class="col-md-3 form-input mb-3 d-none" id="locationContainer">

                                            <label for="location_id" class="form-label">Location</label>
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


                                        <div class="col-md-3 mb-3 form-input">
                                            <label for="datepickersearch" class="form-label">Start
                                                date</label>
                                            <div class="input-group">

                                                <input type="text" class="form-control date-reset" id="datepickersearch"
                                                    name="datepickersearch">
                                                <span class="input-group-text">
                                                    <i class="fa fa-calendar-alt"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <label for="enddatepickersearch" class="form-label">End
                                                date</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control  date-reset"
                                                    id="enddatepickersearch" name="enddatepickersearch">
                                                <span class="input-group-text">
                                                    <i class="fa fa-calendar-alt"></i>
                                                </span>

                                            </div>
                                        </div>


                                        <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                            
                                            <button id="searchform" class="btn search-btn" onclick="filterDashboard()"
                                                type="button">Search</button>
                                            <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve(['class' => 'ms-1'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            
            <div class="col-md-12 mb-3 p-2">
                <div class="card radius-10 p-2">
                    <div class="card-body">
                        <div class="card radius-10 border-top border-0 border-4 border-primary">
                            <div class="card-header">
                                <h5 class="card-title">Legal Register Status</h5>
                            </div>

                        </div>

                        <div class="row">
                            
                            <!-- Legal close -->
                            <div class="col col-md-4 mb-4 no_compliance_available" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">No Compliance Available</p>
                                                <h4 class="my-1 count-value text-black" id="no_compliance_available">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Legal Evaluated Pending -->
                            <div class="col col-md-4 mb-4 legal_evaluated_pending" style="cursor: pointer;">
                                <div class="card card-dashboard-1 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Legal Evaluated Pending</p>
                                                <h4 class="my-1 count-value text-black" id="legal_evaluated_pending">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fa-regular fa-hourglass-half fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col col-md-4 mb-4 legal_evaluated_approved" style="cursor: pointer;">
                                <div class="card card-dashboard-1 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Legal Evaluated Approved</p>
                                                <h4 class="my-1 count-value text-black" id="legal_evaluated_approved">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class='fas fa-check-circle fs-5'></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Legal Evaluated Reject -->
                            <div class="col col-md-4 mb-4 legal_evaluated_reject" style="cursor: pointer;">
                                <div class="card card-dashboard-2 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Legal Evaluated Reject</p>
                                                <h4 class="my-1 count-value text-black" id="legal_evaluated_reject">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fa-regular fa-hourglass-half fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Legal Recommended Approved -->
                            <div class="col col-md-4 mb-4 legal_recommended_approved" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Legal Recommended Approved</p>
                                                <h4 class="my-1 count-value text-black" id="legal_recommended_approved">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Legal Recommended Reject -->
                            <div class="col col-md-4 mb-4 legal_recommended_reject" style="cursor: pointer;">
                                <div class="card card-dashboard-3 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Legal Recommended Reject</p>
                                                <h4 class="my-1 count-value text-black" id="legal_recommended_reject">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class='fas fa-lock fs-5'></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Legal Form-closed -->
                            <div class="col col-md-4 mb-4 legal_approver_approved" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Legal Form Approver & Closed</p>
                                                <h4 class="my-1 count-value text-black" id="legal_approver_approved">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Legal approver Reject -->
                            <div class="col col-md-4 mb-4 legal_approver_reject" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Legal approver Reject</p>
                                                <h4 class="my-1 count-value text-black" id="legal_approver_reject">0</h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>




                            <!-- Legal Total -->
                            <div class="col col-md-4 mb-4 legal_form_total" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Total</p>
                                                <h4 class="my-1 count-value text-black" id="legal_form_total">0</h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6 mb-3">
                                <div class="card radius-10 card-8-gradient">
                                    <div class="card-header">
                                        <h5 class="card-title">Legal Register - Open / Close</h5>
                                    </div>
                                    <div class="card-body" id="legalRegisterOpenClose"></div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="card radius-10 card-8-gradient">
                                    <div class="card-header">
                                        <h5 class="card-title">Legal Register Status Wise</h5>
                                    </div>
                                    <div class="card-body" id="legalRegisterStatusWise"></div>
                                </div>
                            </div>

                            


                        </div>


                    </div>

                    <div class="card-body">
                        <div class="card radius-10 border-top border-0 border-4 border-primary">
                            <div class="card-header">
                                <h5 class="card-title">Legal Register Car Status</h5>
                            </div>

                        </div>
                        <div class="row">

                            <!--CAR Pending -->
                            <div class="col col-md-4 mb-4 legal_car_pending" style="cursor: pointer;">
                                <div class="card card-dashboard-1 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">CAR Pending</p>
                                                <h4 class="my-1 count-value text-black" id="legal_car_pending">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fa-regular fa-hourglass-half fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col col-md-4 mb-4 res_action_pending" style="cursor: pointer;">
                                <div class="card card-dashboard-1 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Responsible Person Action Pending</p>
                                                <h4 class="my-1 count-value text-black" id="res_action_pending">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class='fas fa-check-circle fs-5'></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Responsible Person Accepted -->
                            <div class="col col-md-4 mb-4 res_person_accepted" style="cursor: pointer;">
                                <div class="card card-dashboard-2 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Responsible Person Accepted</p>
                                                <h4 class="my-1 count-value text-black" id="res_person_accepted">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fa-regular fa-hourglass-half fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Responsible Person Rejected -->
                            <div class="col col-md-4 mb-4 res_person_rejected" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Responsible Person Rejected</p>
                                                <h4 class="my-1 count-value text-black" id="res_person_rejected">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- First Level Approval Pending -->
                            <div class="col col-md-4 mb-4 first_level_approve_pending" style="cursor: pointer;">
                                <div class="card card-dashboard-3 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">First Level Approval Pending</p>
                                                <h4 class="my-1 count-value text-black" id="first_level_approve_pending">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class='fas fa-lock fs-5'></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- First Level Approver Approved - Closed -->
                            <div class="col col-md-4 mb-4 first_level_approve_closed" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">First Level Approver Approved - Closed
                                                </p>
                                                <h4 class="my-1 count-value text-black" id="first_level_approve_closed">0
                                                </h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- First Level Approver Rejected -->
                            <div class="col col-md-4 mb-4 first_level_approve_rejected" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">First Level Approver Rejected</p>
                                                <h4 class="my-1 count-value text-black" id="first_level_approve_rejected">
                                                    0</h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Irrelevent - Closed -->
                            <div class="col col-md-4 mb-4 car_irrelevent_closed" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Irrelevent - Closed</p>
                                                <h4 class="my-1 count-value text-black" id="car_irrelevent_closed">0</h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Duplicate - Closed -->
                            <div class="col col-md-4 mb-4 car_duplicate_closed" style="cursor: pointer;">
                                <div class="card card-dashboard-7 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Duplicate - Closed</p>
                                                <h4 class="my-1 count-value text-black" id="car_duplicate_closed">0</h4>
                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-chart-bar fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6 mb-3">
                                <div class="card radius-10 card-8-gradient">
                                    <div class="card-header">
                                        <h5 class="card-title">Legal Register Car - Buisness Wise</h5>
                                    </div>
                                    <div class="card-body" id="legalRegisterCarBuisnessWise"></div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card radius-10 card-8-gradient">
                                    <div class="card-header">
                                        <h5 class="card-title">Legal Register Car - Status Wise</h5>
                                    </div>
                                    <div class="card-body" id="legalRegisterCarStatusWise"></div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card radius-10 card-8-gradient">
                                    <div class="card-header">
                                        <h5 class="card-title">Legal Register Car - Open / Close</h5>
                                    </div>
                                    <div class="card-body" id="legalRegisterCarOpenClose"></div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="card radius-10 card-8-gradient">
                                    <div class="card-header">
                                        <h5 class="card-title">Legal Register Car - Aging Status</h5>
                                    </div>
                                    <div class="card-body" id="legalRegisterCarAgingStatus"></div>
                                </div>
                            </div>




                        </div>


                    </div>
                </div>
            </div>


        </div>
    </div>

    <?php $__env->startPush('script'); ?>
        <script type="text/javascript">
            $(document).ready(function() {

                //Legal_reister
                DisplayLegalRegisterFormStatus();
                DisplayLegalRegisterOpenClose();
                DisplayLegalRegisterStatusWise();
                // DisplayLegalRegisterMonthWiseCount();

                 // legal car
                DisplayLegalRegisterCarCardStatus();
                DisplayBusinessMonthiWiseStatus();
                DisplayLegalRegisterCarStatusWise();
                DisplayLegalRegisterCarOpenClose();
                DisplayLegalRegisterCarAgingStatus();

            });

            var no_compliance_available = '<?php echo e(encryptId(NO_COMPLIANCE_AVAILABLE)); ?>';
            var legal_form_close = '<?php echo e(ACT_CLOSED); ?>';
            var legal_approver_rejected = '<?php echo e(encryptId(LEGAL_APPROVER_REJECTED)); ?>';
            var legal_approver_approved = '<?php echo e(encryptId(LEGAL_APPROVER_APPROVED)); ?>';
            var legal_recomended_rejected = '<?php echo e(encryptId(LEGAL_RECOMMENDED_REJECTED)); ?>';
            var legal_recommended_approved = '<?php echo e(encryptId(LEGAL_RECOMMENDED_APPROVED)); ?>';
            var legal_evaluated_rejected = '<?php echo e(encryptId(LEGAL_EVALUATED_REJECTED)); ?>';
            var legal_evaluated_approved = '<?php echo e(encryptId(LEGAL_EVALUATED_APPROVED)); ?>';
            var legal_evaluated_pending = '<?php echo e(encryptId(LEGAL_EVALUATED_PENDING)); ?>';
            var total = '<?php echo e(encryptId(11)); ?>';

            // var dashboard = '<?php echo e(encryptId('dashboard')); ?>';

            // legal car

            var legal_car_pending = '<?php echo e(encryptId(LEGAL_CAR_PENDING)); ?>'
            var res_action_pending = '<?php echo e(encryptId(LEGAL_CAR_RES_ACTION_PENDING)); ?>'
            var res_person_accepted = '<?php echo e(encryptId(LEGAL_CAR_RES_ACCEPT)); ?>'
            var res_person_rejected = '<?php echo e(encryptId(LEGAL_CAR_RES_REJECTED)); ?>'
            var first_level_approve_pending = '<?php echo e(encryptId(LEGAL_CAR_FINAL_APPROVAL_PENDING)); ?>'
            var first_level_approve_closed = '<?php echo e(encryptId(LEGAL_CAR_FINAL_APPROVAL_APPROVED)); ?>'
            var first_level_approve_rejected = '<?php echo e(encryptId(LEGAL_CAR_FINAL_APPROVAL_REJECTED)); ?>'
            var car_irrelevent_closed = '<?php echo e(encryptId(LEGAL_CAR_IRRELEVENT)); ?>'
            var car_duplicate_closed = '<?php echo e(encryptId(LEGAL_CAR_DUPLICATE)); ?>'


            $(document).ready(function() {
                const buOne = "<?php echo e(encryptId(1)); ?>";

                function updateVisibility() {
                    let selectedBU = $("#bu_id").val();

                    if (selectedBU === buOne) {
                        $("#lineContainer, #typeContainer").removeClass("d-none");
                        $("#locationContainer").addClass("d-none");
                    } else if (selectedBU) {
                        $("#lineContainer, #typeContainer").addClass("d-none");
                        $("#locationContainer").removeClass("d-none");
                    } else {
                        $("#lineContainer, #typeContainer, #locationContainer").addClass(
                            "d-none");
                    }
                }

                $("#bu_id").on("change", updateVisibility);

                updateVisibility();
            });

            $(document).ready(function() {
                $("#bu_id").on("change", function() {
                    let bu_id = $(this).val();

                    if (bu_id) {
                        $.ajax({
                            url: '<?php echo e(admin_url('incident-management/incident-notification/get-location')); ?>',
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
                        url: '<?php echo e(admin_url('incident-management/incident-notification/type-list')); ?>/' +
                            lineId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#type_id').empty().append('<option value="">Select Type</option>');
                            $.each(data, function(key, value) {
                                $('#type_id').append('<option value="' + value.id + '">' + value
                                    .name + '</option>');
                            });
                            $('#type_id').trigger('change.');
                        },
                    });
                } else {
                    $('#type_id').empty().append('<option value="">Select Type</option>');
                    $('#type_id').trigger('change.');
                }
            });

            $(document).on('change', '#type_id', function() {
                var type_id = $(this).val();
                if (type_id) {
                    $.ajax({
                        url: '<?php echo e(admin_url('incident-management/incident-notification/sub-location')); ?>/' +
                            type_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#sub_location_id').empty().append(
                                '<option value="">Select Sub Location</option>');
                            $.each(data, function(key, value) {
                                $('#sub_location_id').append('<option value="' + value.id + '">' +
                                    value.sub_location_name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#sub_location_id').empty().append('<option value="">Select Sub Location</option>');
                }
            });

            // Legal Register
            // Function to load Legal Register card count chart
            function DisplayLegalRegisterFormStatus(from_date = "", to_date = "", bu_unit_id = "", line_id = "", type_id = "",
                location_id = "", act_name_id = "") {
                var url =
                    '<?php echo e(admin_url('legal-register/legal-register-act/dashboard/DisplayLegalRegisterFormStatus')); ?>';

                $('#no_compliance_available').html('');
                $('#legal_evaluated_pending').html('');
                $('#legal_evaluated_approved').html('');
                $('#legal_evaluated_reject').html('');
                $('#legal_recommended_approved').html('');
                $('#legal_recommended_reject').html('');
                $('#legal_approver_approved').html('');
                $('#legal_approver_reject').html('');
                $('#legal_form_total').html('');

                $.ajax({
                    type: 'get',
                    url: url,
                    data: {
                        Fromdate: from_date,
                        Todate: to_date,
                        bu_unit: bu_unit_id,
                        Line: line_id,
                        Type: type_id,
                        Location: location_id,
                        act_name_id: act_name_id
                    },
                    cache: false,
                    success: function(response) {
                        var legalData = response.legal_act_status;

                        $('#legal_evaluated_pending').text(legalData['legal_evaluated_pending' ||
                            '0']);

                        $('#legal_evaluated_approved').text(legalData['legal_evaluated_approved' ||
                            '0']);
                        $('#legal_evaluated_reject').text(legalData['legal_evaluated_reject' ||
                            '0']);
                        $('#legal_recommended_approved').text(legalData['legal_recommended_approved' ||
                            '0']);
                        $('#legal_recommended_reject').text(legalData['legal_recommended_reject' ||
                            '0']);
                        $('#legal_approver_approved').text(legalData['legal_approver_approved' ||
                            '0']);
                        $('#legal_approver_reject').text(legalData['legal_approver_reject' ||
                            '0']);

                        $('#no_compliance_available').text(legalData['no_compliance_available' ||
                            '0']);

                        $('#legal_form_total').text(legalData['total_inspection' ||
                            '0']);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching data: ", error);
                    }
                });
            }

            // Function to load legal register  Open Close
            function DisplayLegalRegisterOpenClose(from_date = "", to_date = "", bu_unit_id = "", line_id = "", type_id = "",
                location_id = "", act_name_id = "") {
                var url =
                    '<?php echo e(admin_url('legal-register/legal-register-act/dashboard/DisplayLegalRegisterOpenClose')); ?>';
                $('#legalRegisterOpenClose').html('');
                $.ajax({
                    type: 'get',
                    url: url,
                    data: {
                        Fromdate: from_date,
                        Todate: to_date,
                        bu_unit: bu_unit_id,
                        Line: line_id,
                        Type: type_id,
                        Location: location_id,
                        act_name_id: act_name_id
                    },
                    cache: false,
                    success: function(dataAjx) {
                        $('#legalRegisterOpenClose').html(dataAjx);
                    },
                });
            }


            // Function to load Legal Register Status Wise
            function DisplayLegalRegisterStatusWise(from_date = "", to_date = "", bu_unit_id = "", line_id = "", type_id = "",
                location_id = "", act_name_id = "") {
                var url =
                    '<?php echo e(admin_url('legal-register/legal-register-act/dashboard/DisplayLegalRegisterStatusWise')); ?>';
                $('#legalRegisterStatusWise').html('');
                $.ajax({
                    type: 'get',
                    url: url,
                    data: {
                        Fromdate: from_date,
                        Todate: to_date,
                        bu_unit: bu_unit_id,
                        Line: line_id,
                        Type: type_id,
                        Location: location_id,
                        act_name_id: act_name_id


                    },
                    cache: false,
                    success: function(dataAjx) {
                        $('#legalRegisterStatusWise').html(dataAjx);
                    },
                });
            }

            // functoin to load legal register Month wise count
                function DisplayLegalRegisterMonthWiseCount(from_date = "", to_date = "", bu_unit_id = "", line_id = "", type_id = "",
                location_id = "", act_name_id = "") {
                var url = '<?php echo e(admin_url('legal-register/legal-register-act/dashboard/DisplayLegalRegisterMonthWiseCount')); ?>';
                $('#legalRegisterStatusMonthWiseCount').html('');
                $.ajax({
                    type: 'get',
                    url: url,
                    data: {
                        Fromdate: from_date,
                        Todate: to_date,
                        bu_unit: bu_unit_id,
                        Line: line_id,
                        Type: type_id,
                        Location: location_id,
                        act_name_id: act_name_id
                    },
                    cache: false,
                    success: function(dataAjx) {
                        $('#legalRegisterStatusMonthWiseCount').html(dataAjx);
                    },
                });
            }

            // Legal Car
            // function to load lega car card status
            function DisplayLegalRegisterCarCardStatus(from_date = "", to_date = "", bu_unit_id = "", line_id = "", type_id =
                "",
                location_id = "", act_name_id = "") {
                var url =
                    '<?php echo e(admin_url('legal-register/legal-register-act/dashboard/DisplayLegalRegisterCarCardStatus')); ?>';

                $('#legal_car_pending').html('');
                $('#res_action_pending').html('');
                $('#res_person_accepted').html('');
                $('#res_person_rejected').html('');
                $('#first_level_approve_pending').html('');
                $('#first_level_approve_closed').html('');
                $('#first_level_approve_rejected').html('');
                $('#car_irrelevent_closed').html('');
                $('#car_duplicate_closed').html('');

                $.ajax({
                    type: 'get',
                    url: url,
                    data: {
                        Fromdate: from_date,
                        Todate: to_date,
                        bu_unit: bu_unit_id,
                        Line: line_id,
                        Type: type_id,
                        Location: location_id,
                        act_name_id: act_name_id
                    },
                    cache: false,
                    success: function(response) {
                        var legalCarData = response.legal_car_status;

                        $('#legal_car_pending').text(legalCarData['legal_car_pending' ||
                            '0']);

                        $('#res_action_pending').text(legalCarData['res_action_pending' ||
                            '0']);
                        $('#res_person_accepted').text(legalCarData['res_person_accepted' ||
                            '0']);
                        $('#res_person_rejected').text(legalCarData['res_person_rejected' ||
                            '0']);
                        $('#first_level_approve_pending').text(legalCarData['first_level_approve_pending' ||
                            '0']);
                        $('#first_level_approve_closed').text(legalCarData['first_level_approve_closed' ||
                            '0']);
                        $('#first_level_approve_rejected').text(legalCarData['first_level_approve_rejected' ||
                            '0']);

                        $('#car_irrelevent_closed').text(legalCarData['car_irrelevent_closed' ||
                            '0']);

                        $('#car_duplicate_closed').text(legalCarData['car_duplicate_closed' ||
                            '0']);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching data: ", error);
                    }
                });
            }

            // function to load legal car month wise basd on business
            function DisplayBusinessMonthiWiseStatus(from_date = "", to_date = "", bu_unit_id = "", line_id = "", type_id = "",
                location_id = "", act_name_id = "") {
                var url =
                    '<?php echo e(admin_url('legal-register/legal-register-act/dashboard/DisplayBusinessMonthiWiseStatus')); ?>';
                $('#legalRegisterCarBuisnessWise').html('');
                $.ajax({
                    type: 'get',
                    url: url,
                    data: {
                        Fromdate: from_date,
                        Todate: to_date,
                        bu_unit: bu_unit_id,
                        Line: line_id,
                        Type: type_id,
                        Location: location_id,
                        act_name_id: act_name_id
                    },
                    cache: false,
                    success: function(dataAjx) {
                        $('#legalRegisterCarBuisnessWise').html(dataAjx);
                    },
                });
            }

            // function to load car status wise
            function DisplayLegalRegisterCarStatusWise(from_date = "", to_date = "", bu_unit_id = "", line_id = "", type_id =
                "",
                location_id = "", act_name_id = "") {
                var url = '<?php echo e(admin_url('legal-register/legal-register-act/dashboard/DisplayLegalRegisterCarStatusWise')); ?>';
                $('#legalRegisterCarStatusWise').html('');
                $.ajax({
                    type: 'get',
                    url: url,
                    data: {
                        Fromdate: from_date,
                        Todate: to_date,
                        bu_unit: bu_unit_id,
                        Line: line_id,
                        Type: type_id,
                        Location: location_id,
                        act_name_id: act_name_id
                    },
                    cache: false,
                    success: function(dataAjx) {
                        $('#legalRegisterCarStatusWise').html(dataAjx);
                    },
                });
            }


            // function to load car open/close wise
            function DisplayLegalRegisterCarOpenClose(from_date = "", to_date = "", bu_unit_id = "", line_id = "", type_id = "",
                location_id = "", act_name_id = "") {
                var url = '<?php echo e(admin_url('legal-register/legal-register-act/dashboard/DisplayLegalRegisterCarOpenClose')); ?>';
                $('#legalRegisterCarOpenClose').html('');
                $.ajax({
                    type: 'get',
                    url: url,
                    data: {
                        Fromdate: from_date,
                        Todate: to_date,
                        bu_unit: bu_unit_id,
                        Line: line_id,
                        Type: type_id,
                        Location: location_id,
                        act_name_id: act_name_id
                    },
                    cache: false,
                    success: function(dataAjx) {
                        $('#legalRegisterCarOpenClose').html(dataAjx);
                    },
                });
            }


            // function to load car Aging Status
            function DisplayLegalRegisterCarAgingStatus(from_date = "", to_date = "", bu_unit_id = "", line_id = "", type_id =
                "",
                location_id = "", act_name_id = "") {
                var url = '<?php echo e(admin_url('legal-register/legal-register-act/dashboard/DisplayLegalRegisterCarAgingStatus')); ?>';
                $('#legalRegisterCarAgingStatus').html('');
                $.ajax({
                    type: 'get',
                    url: url,
                    data: {
                        Fromdate: from_date,
                        Todate: to_date,
                        bu_unit: bu_unit_id,
                        Line: line_id,
                        Type: type_id,
                        Location: location_id,
                        act_name_id: act_name_id
                    },
                    cache: false,
                    success: function(dataAjx) {
                        $('#legalRegisterCarAgingStatus').html(dataAjx);
                    },
                });
            }



            // filter
            function filterDashboard() {
                let from_date = $('#datepickersearch').val();
                let to_date = $('#enddatepickersearch').val();
                let bu_unit_id = $('#bu_id').val();
                let line_id = $('#line_id').val();
                let type_id = $('#type_id').val();
                let location_id = $('#location_id').val();
                let act_name_id = $('#act_name_id').val();

                // inspection
                DisplayLegalRegisterFormStatus(from_date, to_date, bu_unit_id, line_id, type_id, location_id, act_name_id);
                DisplayLegalRegisterOpenClose(from_date, to_date, bu_unit_id, line_id, type_id, location_id, act_name_id);
                DisplayLegalRegisterStatusWise(from_date, to_date, bu_unit_id, line_id, type_id, location_id, act_name_id);
                DisplayLegalRegisterMonthWiseCount(from_date, to_date, bu_unit_id, line_id, type_id, location_id, act_name_id);

                DisplayLegalRegisterCarCardStatus(from_date, to_date, bu_unit_id, line_id, type_id, location_id, act_name_id);
                DisplayBusinessMonthiWiseStatus(from_date, to_date, bu_unit_id, line_id, type_id, location_id, act_name_id);
                DisplayLegalRegisterCarStatusWise(from_date, to_date, bu_unit_id, line_id, type_id, location_id, act_name_id);
                DisplayLegalRegisterCarOpenClose(from_date, to_date, bu_unit_id, line_id, type_id, location_id, act_name_id);
                DisplayLegalRegisterCarAgingStatus(from_date, to_date, bu_unit_id, line_id, type_id, location_id, act_name_id);

             }

            // filter
            $('#formsearch').submit(function(e) {
                e.preventDefault();
                filterDashboard();
            });


            $(document).on('click', '#resetform', function() {
                $('#formsearch .select2').val('').trigger('change');
                $('#formsearch .date-reset').val('');
                $('#formsearch .date-reset').trigger('change');
                $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
                filterDashboard();
            });


            function cardRedirectUrl(url, value) {
                let Fromdate = $('#datepickersearch').val();
                let Todate = $('#enddatepickersearch').val();
                let bu_unit = $('#bu_id').val();
                let line_id = $('#line_id').val();
                let type_id = $('#type_id').val();
                let location_id = $('#location_id').val();
                let act_id = $('#act_name_id').val();

                let form = $('<form>', {
                    method: 'POST',
                    action: url,
                });

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: '<?php echo e(csrf_token()); ?>'
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'legal_overall_status',
                    value: value
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'datepickersearch',
                    value: Fromdate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'enddatepickersearch',
                    value: Todate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'bu_id',
                    value: bu_unit
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'line_id',
                    value: line_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'type_id',
                    value: type_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'location_id',
                    value: location_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'act_id',
                    value: act_id
                }))

                $('body').append(form);
                form.submit();
            }

            function redirectchartUrl(chart_type, id, url) {
                let Fromdate = $('#datepickersearch').val();
                let Todate = $('#enddatepickersearch').val();
                let bu_unit = $('#bu_id').val();
                let line_id = $('#line_id').val();
                let type_id = $('#type_id').val();
                let location_id = $('#location_id').val();
                let act_id = $('#act_name_id').val();


                let form = $('<form>', {
                    method: 'POST',
                    action: url,
                });

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: "<?php echo e(csrf_token()); ?>"
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: chart_type,
                    value: id
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'datepickersearch',
                    value: Fromdate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'enddatepickersearch',
                    value: Todate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'bu_id',
                    value: bu_unit
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'line_id',
                    value: line_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'type_id',
                    value: type_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'act_id',
                    value: act_id
                }))
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'location_id',
                    value: location_id
                }));

                $('body').append(form);
                form.submit();
            }


            // var url = "<?php echo e(admin_url('legal-register/legal-register-act/list')); ?>/" + dashboard;
            var url = "<?php echo e(admin_url('legal-register/legal-register-act/list')); ?>";
            $('.legal_evaluated_pending').on('click', function() {
                redirecturl = url;
                cardRedirectUrl(redirecturl, legal_evaluated_pending);
            });
            $('.legal_evaluated_approved').on('click', function() {
                redirecturl = url;
                cardRedirectUrl(redirecturl, legal_evaluated_approved);
            });
            $('.legal_evaluated_reject').on('click', function() {
                redirecturl = url;
                cardRedirectUrl(redirecturl, legal_evaluated_rejected);
            });
            $('.legal_recommended_approved').on('click', function() {
                redirecturl = url;
                cardRedirectUrl(redirecturl, legal_recommended_approved);
            });
            $('.legal_recommended_reject').on('click', function() {
                redirecturl = url;
                cardRedirectUrl(redirecturl, legal_recomended_rejected);
            });
            $('.legal_approver_approved').on('click', function() {
                redirecturl = url;
                cardRedirectUrl(redirecturl, legal_approver_approved);
            });
            $('.legal_approver_reject').on('click', function() {
                redirecturl = url;
                cardRedirectUrl(redirecturl, legal_approver_rejected);
            });
            $('.no_compliance_available').on('click', function() {
                redirecturl = url;
                cardRedirectUrl(redirecturl, no_compliance_available);
            });
            $('.legal_form_total').on('click', function() {
                redirecturl = url;
                cardRedirectUrl(redirecturl, total);
            });

            // legal car
            var legalCarUrl = "<?php echo e(admin_url('legal-register/legal-register-car/list')); ?>";

            $('#legal_car_pending').on('click', function() {
                var redirectCarUrl = legalCarUrl;
                cardRedirectUrl(redirectCarUrl, legal_car_pending)
            })

            $('#res_action_pending').on('click', function() {
                var redirectCarUrl = legalCarUrl;
                cardRedirectUrl(redirectCarUrl, res_action_pending)
            })

            $('#res_person_accepted').on('click', function() {
                var redirectCarUrl = legalCarUrl;
                cardRedirectUrl(redirectCarUrl, res_person_accepted)
            })

            $('#res_person_rejected').on('click', function() {
                var redirectCarUrl = legalCarUrl;
                cardRedirectUrl(redirectCarUrl, res_person_rejected)
            })

            $('#first_level_approve_pending').on('click', function() {
                var redirectCarUrl = legalCarUrl;
                cardRedirectUrl(redirectCarUrl, first_level_approve_pending)
            })

            $('#first_level_approve_closed').on('click', function() {
                var redirectCarUrl = legalCarUrl;
                cardRedirectUrl(redirectCarUrl, first_level_approve_closed)
            })

            $('#first_level_approve_rejected').on('click', function() {
                var redirectCarUrl = legalCarUrl;
                cardRedirectUrl(redirectCarUrl, first_level_approve_rejected)
            })

            $('#car_irrelevent_closed').on('click', function() {
                var redirectCarUrl = legalCarUrl;
                cardRedirectUrl(redirectCarUrl, car_irrelevent_closed)
            })

            $('#car_duplicate_closed').on('click', function() {
                var redirectCarUrl = legalCarUrl;
                cardRedirectUrl(redirectCarUrl, car_duplicate_closed)
            })


            function legalMonthWiseRedirectUrl(chart_type, month, id, url) {
                let Fromdate = $('#datepickersearch').val();
                let Todate = $('#enddatepickersearch').val();
                let bu_unit = $('#bu_id').val();
                let line_id = $('#line_id').val();
                let type_id = $('#type_id').val();
                let location_id = $('#location_id').val();
                let act_id = $('#act_name_id').val();


                let form = $('<form>', {
                    method: 'POST',
                    action: url,
                });

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: "<?php echo e(csrf_token()); ?>"
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'chart_type',
                    value: chart_type
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'datepickersearch',
                    value: Fromdate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'enddatepickersearch',
                    value: Todate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'bu_id',
                    value: bu_unit
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'line_id',
                    value: line_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'type_id',
                    value: type_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'location_id',
                    value: location_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'month',
                    value: month
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'act_id',
                    value: act_id
                }))
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'legal_act_bu_id',
                    value: id
                }));

                $('body').append(form);
                form.submit();
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\legal_register_act\dashboard.blade.php ENDPATH**/ ?>