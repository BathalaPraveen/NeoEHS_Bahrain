<?php $__env->startSection('title', 'Legal Register Form Add'); ?>
<?php $__env->startSection('pageurl', admin_url('legal-register/legal-register-form/add')); ?>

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item" aria-current="page">Legal Register Form</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Form Add</li>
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
                                            <h5 class="card-title">Legal Register Form Add</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('legal-register/legal-register-form/list/' . encryptId($id))).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="legal_register_form_add" novalidate method="POST"
                                    action="<?php echo e(admin_url('legal-register/legal-register-form/add/submit')); ?> "
                                    autocomplete="off" enctype="multipart/form-data">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">

                                            <?php echo csrf_field(); ?>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="act_form_auto_id" class="form-label require">Act Form Auto
                                                    ID</label>
                                                <input type="text" name="act_form_auto_id" class="form-control"
                                                    id="act_form_auto_id" value="<?php echo e(getsequence('ActForm')); ?>" readonly
                                                    required>
                                            </div>


                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="part" class="form-label require">Part</label>
                                                <input type="text" name="part" class="form-control" id="part"
                                                    required>
                                            </div>


                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="section" class="form-label require">Section</label>
                                                <input type="text" name="section" class="form-control" id="section">
                                            </div>

                                            <div class="col-md-12 mb-3 form-input">
                                                <label for="summery_item" class="form-label require">Summary Item</label>
                                                <textarea name="summery_item" class="form-control " id="summery_item" rows="3"></textarea>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="main_bu_id" class="form-label require">Business
                                                    Unit</label>
                                                <select name="main_bu_id" class="form-control select2" id="main_bu_id"
                                                    required>
                                                    <option value="" selected>Select business Unit</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $business_unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $business): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($business->id)); ?>">
                                                            <?php echo e($business->businees_unit_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input" id="lineContainer" style="display: none;">
                                                <label for="main_line_id" class="form-label require">Line</label>
                                                <select name="main_line_id" class="form-control select2" id="main_line_id">
                                                    <option value="" selected>Select Line</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lineData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($line->id)); ?>"><?php echo e($line->line_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['main_line_id'];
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

                                            <div class="col-md-4 mb-3 form-input" id="locationContainer">
                                                <label for="main_location_id" class="form-label ">Location</label>
                                                <select name="main_location_id" class="form-control select2"
                                                    id="main_location_id">
                                                    <option value="" selected>Select Location</option>
                                                </select>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['main_location_id'];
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


                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="department" class="form-label require">Application</label>
                                                <select name="department[]" id="department" style="width: 100%"
                                                    class="form-control select2" multiple>
                                                    <option value="all">Select All</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($department->id)); ?>"
                                                            <?php echo e(in_array(encryptId($department->id), old('department', [])) ? 'selected' : ''); ?>>
                                                            <?php echo e($department->department_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <div class="col-md-12 form-input">
                                                    <label class="form-label require">Compliances</label>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check-inline">
                                                        <input class="compliances" type="radio" value="1"
                                                            id="Yes" name="compliances">
                                                        <label class="" for="Yes">
                                                            Yes
                                                        </label>
                                                    </div>
                                                    <div class="form-check-inline">
                                                        <input class="compliances" type="radio" value="2"
                                                            id="No" name="compliances">
                                                        <label class="" for="No">
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['compliances'];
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

                                            <div class="car-container d-none ">
                                                <div
                                                    style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:10px;">
                                                    <h5>Compliance Details</h5>
                                                </div>
                                                <div class="row">

                                                    <div class="col-md-4 mb-3 form-input">
                                                        <label for="bu_id" class="form-label require">Business
                                                            Unit</label>
                                                        <input type="text" name="bu" class="form-control"
                                                            id="bu_id"
                                                            value="<?php echo e(getBusinessname(Auth::user()->bu_id)); ?>" readonly>
                                                    </div>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bu_id === 'Rapid Rail'): ?>
                                                        <div class="col-md-4 mb-3 form-input" id="lineContainer">
                                                            <label for="line_id" class="form-label require">Line</label>
                                                            <select name="line_id" class="form-control select2"
                                                                id="line_id" required>
                                                                <option value="" selected>Select Line</option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lineData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e(encryptId($line->id)); ?>">
                                                                        <?php echo e($line->line_name); ?></option>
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

                                                        <div class="col-md-4 mb-3 form-input" id="typeContainer">
                                                            <label for="type_id" class="form-label require">Type</label>
                                                            <select name="type_id" id="type_id"
                                                                class="form-control select2">
                                                                <option value="">Select Type</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-4 mb-3 form-input" id="subLocationContainer">
                                                            <label for="sub_location_id" class="form-label require">Sub
                                                                Location</label>
                                                            <select name="sub_location_id" id="sub_location_id"
                                                                class="form-control select2">
                                                                <option value="">Select Sub Location</option>
                                                            </select>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="col-md-4 mb-3 form-input" id="locationContainer">
                                                            <label for="location_id"
                                                                class="form-label require">Location</label>
                                                            <select name="location_id" class="form-control select2"
                                                                id="location_id">
                                                                <option value="" selected>Select Location
                                                                </option>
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
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                    <div class="col-md-4 mb-3 form-input">
                                                        <label for="send_to_department"
                                                            class="form-label require">Department</label>
                                                        <input type="text" name="send_to_department"
                                                            class="form-control" id="send_to_department"
                                                            value="<?php echo e(getDepartmentname(Auth::user()->department)); ?>"
                                                            readonly>
                                                    </div>

                                                    <div class="col-md-4 mb-3 form-input">
                                                        <label for="non_conformance" class="form-label require">Non
                                                            Conformance</label>
                                                        <select name="non_conformance" id="non_conformance"
                                                            style="width: 100%" class="form-control select2">
                                                            <option value="">Select Non-Conformance</option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $nonconformance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nonconformance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <option value="<?php echo e(encryptId($nonconformance->id)); ?>">
                                                                    <?php echo e($nonconformance->non_conformance); ?></option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-4 mb-3 form-input">
                                                        <label for="remark" class="form-label require">Remark</label>
                                                        <input type="text" name="remark" class="form-control"
                                                            id="remark" required>
                                                    </div>

                                                    <div class="col-md-4 form-input">
                                                        <label for="issued_by_id" class="form-label require">Issued
                                                            by</label>
                                                        <input type="text" name="issued_by_id" class="form-control"
                                                            id="issued_by_id" value="<?php echo e(getUsername(Auth::user()->id)); ?>"
                                                            readonly required>
                                                    </div>


                                                    <div class="col-md-4 form-input">
                                                        <label for="issue_date " class="form-label require">Issue
                                                            Date</label>
                                                        <div class="input-group">
                                                            <input type="text" name="issue_date" class="form-control"
                                                                id="issue_date" value="<?php echo e(todaydate()); ?>" required>
                                                            <span class="input-group-text">
                                                                <i class="fa fa-calendar-alt"></i>
                                                            </span>
                                                        </div>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['issue_date'];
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
                                                        <label for="targeted_date" class="form-label require">Targeted
                                                            Date</label>
                                                        <div class="input-group">
                                                            <input type="text" name="targeted_date"
                                                                class="form-control date-start-today" id="targeted_date"
                                                                value="" required>
                                                            <span class="input-group-text">
                                                                <i class="fa fa-calendar-alt"></i>
                                                            </span>
                                                        </div>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['targeted_date'];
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

                                                </div>

                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-md-12">
                                                    <label for="uploads" class="form-label require">Document
                                                        upload</label>
                                                    <div class="btn btn-primary btn-sm addImage">Add More</div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row fileuploadrow">
                                            <div class="col-md-3 form-input">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-preview img-thumbnail" data-trigger="fileinput"
                                                        style="width: 200px; height: 150px;">
                                                    </div>
                                                    <div style="display: inline-block;float:left;margin-right:5px;">
                                                        <span class="btn-file" style="display: inline-block;">
                                                            <span class=" btn btn-sm btn-primary fileinput-new">Upload
                                                                attachment</span>
                                                            <span
                                                                class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                            <input type="file" name="evidence_upload[]"
                                                                id="evidence_upload"
                                                                class="initialfilerequire image-font-size"
                                                                accept="application/pdf"
                                                                data-msg-accept="Accepts only pdf files"
                                                                data-rule-required="true"
                                                                data-msg-required="Please upload pdf"
                                                                onchange="validatePdfType(this)">
                                                        </span>
                                                        <a href="#" class="btn btn-sm btn-danger fileinput-exists"
                                                            data-dismiss="fileinput">Remove</a>

                                                    </div>
                                                </div>
                                                <p class="upload-mini-txt image-font-size">Accepts only pdf files</p>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['evidence_upload[]'];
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
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Remarks</label>
                                                <textarea name="remarks" id="remarks" rows="3" class="form-control"></textarea>
                                            </div>
                                        </div>
                                        <input type="hidden" name="legal_register_act_id" value="<?php echo e(encryptId($id)); ?>">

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
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        function validatePdfType(input) {
            const maxSize = 20 * 1024 * 1024;
            const parentDiv = input.closest(".fileinput");
            const errorMsg = parentDiv ? parentDiv.querySelector(".fileError") : null;
            const file = input.files[0];

            if (file) {
                const isPDF = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                const isTooLarge = file.size > maxSize;

                if (!isPDF) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File Type',
                        text: 'Please upload a PDF file!',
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

            $('#department').select2({
                placeholder: 'Select Department(s)',
                allowClear: true
            });

            $('#department').on('select2:select', function(e) {
                if (e.params.data.id === 'all') {
                    const allVals = $('#department option:not([value="all"])').map(function() {
                        return $(this).val();
                    }).get();
                    $('#department').val(allVals).trigger('change');
                }
            });

            $('#department').on('select2:unselect', function(e) {
                if (e.params.data.id === 'all') {
                    $('#department').val(null).trigger('change');
                }
            });

            var html = `<div class="col-md-3 form-input">
        <div class="fileinput fileinput-new" data-provides="fileinput">
            <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"></div>
            <div style="display: inline-block; float:left; margin-right:5px;">
                <span class="btn-file">
                    <span class="btn btn-sm btn-primary fileinput-new">Select PDF</span>
                    <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                    <input type="file" name="evidence_upload[]" accept="application/pdf" class="image-font-size validate-file"
                       onchange="validatePdfType(this)">
                </span>
                <span class="btn btn-sm btn-danger deleteFile">Delete</span>
            </div>
        </div>
        <p class="upload-mini-txt image-font-size">Accepts only PDF files (Max size: 5MB)</p>
    </div>`;

            $('.addImage').click(function() {
                var count = $('.fileuploadrow .col-md-3').length;
                if (count >= 5) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Limit Reached',
                        text: 'You can upload a maximum of 5 documents.',
                    });
                    return false;
                }
                $('.fileuploadrow').append(html);
            });


            $(document).on('click', '.deleteFile', function() {
                $(this).closest('.col-md-3').remove();
            });


            $(document).on('change', 'input[type="file"]', function(event) {
                var input = event.target;
                var file = input.files[0];

                if (file) {

                    if (file.type !== "application/pdf") {
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid File Type',
                            text: 'Only PDF files are allowed.',
                        });
                        $(input).val('');
                        return;
                    }


                    if (file.size > 5 * 1024 * 1024) {
                        Swal.fire({
                            icon: 'error',
                            title: 'File Too Large',
                            text: 'File size should be less than 5MB.',
                        });
                        $(input).val('');
                        return;
                    }

                    var reader = new FileReader();
                    var previewContainer = $(input).closest('.fileinput').find('.fileinput-preview');

                    reader.onload = function(e) {
                        previewContainer.html(
                            '<img src="/path-to-pdf-icon.png" style="max-width: 100%; max-height: 100%; object-fit: contain;">'
                        );
                    };
                    reader.readAsDataURL(file);
                }
            });

            $(document).ready(function() {

                $("#bu_id").on("change", function() {
                    let bu_id = `<?php echo e(encryptId(Auth::user()->bu_id)); ?>`;
                    if (bu_id) {
                        $.ajax({
                            url: '<?php echo e(admin_url('legal-register/legal-register-form/get-location')); ?>',
                            type: "GET",
                            data: {
                                bu_id: bu_id
                            },
                            success: function(response) {
                                $("#location_id").empty().append(
                                    '<option value="" selected>Select Location</option>'
                                );
                                if (response.locations && response.locations.length >
                                    0) {
                                    $.each(response.locations, function(index,
                                        location) {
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
                }).trigger("change");
            });



            $(document).on('change', '#line_id', function() {
                var lineId = $(this).val();
                if (lineId) {
                    $.ajax({
                        url: '<?php echo e(admin_url('legal-register/legal-register-form/type-list')); ?>/' +
                            lineId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#type_id').empty().append(
                                '<option value="">Select Type</option>');
                            $.each(data, function(key, value) {
                                $('#type_id').append('<option value="' + value.id +
                                    '">' + value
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
                        url: '<?php echo e(admin_url('legal-register/legal-register-form/sub-location')); ?>/' +
                            type_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#sub_location_id').empty().append(
                                '<option value="">Select Sub Location</option>');
                            $.each(data, function(key, value) {
                                $('#sub_location_id').append('<option value="' + value
                                    .id + '">' +
                                    value.sub_location_name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#sub_location_id').empty().append('<option value="">Select Sub Location</option>');
                }
            });

            $(document).ready(function() {

                $("#main_bu_id").on("change", function() {
                    let main_bu_id = $(this).val();

                    if (main_bu_id) {
                        $.ajax({
                            url: '<?php echo e(admin_url('legal-register/legal-register-form/get-mainlocation')); ?>',
                            type: "GET",
                            data: {
                                main_bu_id: main_bu_id
                            },
                            success: function(response) {
                                $("#main_location_id").empty().append(
                                    '<option value="" selected>Select Location</option>'
                                );
                                if (response.Mainlocations && response.Mainlocations
                                    .length >
                                    0) {
                                    $.each(response.Mainlocations, function(index,
                                        location) {
                                        $("#main_location_id").append(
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
                }).trigger("change");
            });

            $(document).ready(function() {
                function toggleLineOrLocation() {
                    const selectedText = $("#main_bu_id option:selected").text().trim();

                    if (selectedText === "Rapid Rail") {
                        $("#lineContainer").show();
                        $("#locationContainer").hide();
                    } else if (selectedText === "PMB") {
                        $("#lineContainer").hide();
                        $("#locationContainer").hide();
                    } else {
                        $("#lineContainer").hide();
                        $("#locationContainer").show();
                    }
                }

                $("#main_bu_id").on("change", function() {
                    toggleLineOrLocation();
                });

                toggleLineOrLocation();
            });

            $(document).on('click', '.deleteFile', function(e) {
                e.preventDefault();

                let $this = $(this);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to remove this attachment?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, remove it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $this.closest('.col-md-3').remove();
                        Swal.fire(
                            'Removed!',
                            'The attachment has been removed.',
                            'success'
                        );
                    }
                });
            });

            $('input[name="compliances"]').on("change", function() {
                if ($(this).val() === "2") {
                    $(".car-container").removeClass("d-none");
                } else {
                    $(".car-container").addClass("d-none");
                }
            });

            $.validator.addMethod("regex", function(value, element, param) {
                return this.optional(element) || new RegExp(param).test(value);
            }, "Invalid format.");

            $("#legal_register_form_add").validate({
                ignore: [],
                rules: {
                    part: {
                        required: true,
                        maxlength: 5,
                        regex: "^[a-zA-Z0-9]+$"
                    },
                    section: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        regex: "^[a-zA-Z0-9\\s\\-_'\"()]+$"
                    },
                    summery_item: {
                        required: true,
                        minlength: 3,
                        maxlength: 5000,
                        regex: "^[a-zA-Z0-9\\s\\-_'\"()]+$"
                    },
                    main_bu_id:{
                        required: true,
                    },
                    "department[]": {
                        required: true,
                        minlength: 1
                    },
                    "evidence_upload[]": {
                        required: true,
                    },
                    remarks: {
                        required: true,
                        minlength: 3,
                        maxlength: 5000,
                        regex: "^[a-zA-Z0-9\\s\\-_'\"()]+$"
                    },
                    compliances: {
                        required: true
                    },

                    send_to_department: {
                        required: function() {
                            return $("input[name='compliances']:checked").val() === "2";
                        }
                    },
                    targeted_date: {
                        required: function() {
                            return $("input[name='compliances']:checked").val() === "2";
                        }
                    },
                    line_id: {
                        required: function() {
                            return $("input[name='compliances']:checked").val() === "2";
                        }
                    },
                    type_id: {
                        required: function() {
                            return $("input[name='compliances']:checked").val() === "2";
                        }
                    },
                    sub_location_id: {
                        required: function() {
                            return $("input[name='compliances']:checked").val() === "2";
                        }
                    },
                    location_id: {
                        required: function() {
                            return $("input[name='compliances']:checked").val() === "2";
                        }
                    },
                    remark: {
                        required: function() {
                            return $("input[name='compliances']:checked").val() === "2";
                        }
                    },
                    issue_date: {
                        required: true
                    },
                    non_conformance: {
                        required: function() {
                            return $("input[name='compliances']:checked").val() === "2";
                        }
                    }
                },
                messages: {
                    part: {
                        required: "Part is required.",
                        maxlength: "Maximum 5 characters allowed.",
                        regex: "Only alphanumeric characters are allowed."
                    },
                    section: {
                        required: "Section is required.",
                        minlength: "Minimum 3 characters required.",
                        maxlength: "Maximum 100 characters allowed.",
                        regex: "Only alphanumeric and - _ ' \" ( ) characters allowed."
                    },
                    summery_item: {
                        required: "Summary item is required.",
                        minlength: "Minimum 3 characters required.",
                        maxlength: "Maximum 5000 characters allowed.",
                        regex: "Only alphanumeric and - _ ' \" ( ) characters allowed."
                    },
                    main_bu_id: {
                        required: "please select Business Unit",
                    },
                    "department[]": {
                        required: "Please select at least one department."
                    },
                    "evidence_upload[]": {
                        required: "Please upload at least one attachment.",
                    },
                    compliances: "Please select a compliance option.",
                    send_to_department: "Please select a department.",
                    line_id: "Please select a line.",
                    type_id: "Please select a type.",
                    sub_location_id: "Please select a sub location.",
                    location_id: "Please select a location.",
                    targeted_date: "Please provide date and time.",
                    remark: {
                        required: "Please enter remark.",
                        minlength: "Minimum 3 characters required.",
                        maxlength: "Maximum 5000 characters allowed.",
                    },
                    issue_date: "Please enter the issue date.",
                    non_conformance: "Please select non-conformance."
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.parent('.input-group').length) {
                        element.parent().after(error);
                    } else {
                        element.closest('.form-input').append(error);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    var errors = validator.numberOfInvalids();
                    if (errors) {
                        $('html, body').animate({
                            scrollTop: $(validator.errorList[0].element).offset().top - 100
                        }, 600);
                    }
                }
            });

        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\legal_form\add.blade.php ENDPATH**/ ?>