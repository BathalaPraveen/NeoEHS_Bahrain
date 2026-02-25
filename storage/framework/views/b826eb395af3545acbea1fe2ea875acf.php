<?php $__env->startSection('title', 'Legal Register Form Edit'); ?>
<?php $__env->startSection('pageurl', admin_url('legal-register/legal-register-form/edit')); ?>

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register Form</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="<?php echo e(admin_url('legal-register/legal-register-form/list/' . $legalregister->id)); ?>">Legal
                                    Register Form List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Form Edit</li>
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
                                            <h5 class="card-title">Legal Register Form Edit</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregister->legal_register_act_id))).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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


                                <form id="legalregister_edit" novalidate method="POST"
                                    action="<?php echo e(admin_url('legal-register/legal-register-form/edit/submit')); ?>">
                                    <?php echo csrf_field(); ?>

                                    <input type="hidden" name="id" id="id"
                                        value="<?php echo e(encryptId($legalregister->id)); ?>">
                                    <div class="p-4 border rounded">
                                        <div class="row g-3">

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="act_form_auto_id" class="form-label require">
                                                    Legal Act Auto ID</label>
                                                <input type="text" name="act_form_auto_id" class="form-control"
                                                    id="act_form_auto_id" value="<?php echo e($legalregister->act_form_auto_id); ?>"
                                                    readonly required>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="part" class="form-label require">Part</label>
                                                <input type="text" name="part" class="form-control" id="part"
                                                    value="<?php echo e($legalregister->part); ?>">
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="section" class="form-label require">Section</label>
                                                <input type="text" name="section" class="form-control" id="section"
                                                    value="<?php echo e($legalregister->section); ?>">
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Summary Item</label>
                                                    <textarea name="summery_item" id="summery_item" rows="3" class="form-control"><?php echo e($legalregister->summery_item); ?></textarea>
                                                </div>
                                            </div>


                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="main_bu_id" class="form-label require">Business Unit</label>
                                                <select name="main_bu_id" class="form-control select2" id="main_bu_id"
                                                    required>
                                                    <option value="" disabled>Select Business Unit</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $business_unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $business): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($business->id)); ?>"
                                                            <?php if($business->id == $legalregister->main_bu_id): ?> selected <?php endif; ?>>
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
                                                        <option value="<?php echo e(encryptId($line->id)); ?>"
                                                            <?php if($line->id == $legalregister->main_line_id): ?> selected <?php endif; ?>>
                                                            <?php echo e($line->line_name); ?>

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
                                                <label for="main_location_id" class="form-label require">Location</label>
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
                                                <select name="department[]" id="department[]" class="form-control select2"
                                                    style="width: 100%" multiple>
                                                    <option value="all">Select All</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($department->id)); ?>"
                                                            <?php echo e(in_array($department->id, string_to_array($legalregister->department)) ? 'selected' : ''); ?>>
                                                            <?php echo e($department->department_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <div>
                                                        <label class="form-label">Compliance</label>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-2 d-flex">

                                                            <p><?php echo e($legalregister->compliances == 1 ? 'Yes' : 'NO'); ?>

                                                            <p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legalregister->compliances == 2): ?>

                                                <div class="">
                                                    <div
                                                        style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:10px;">
                                                        <h5>Compliance Details</h5>
                                                    </div>
                                                    <div class="row">

                                                        <div class="col-md-4 mb-3 form-input">
                                                            <label for="bu" class="form-label">Business Unit</label>
                                                            <input type="text" class="form-control" id="bu"
                                                                value="<?php echo e(getBusinessname($legalregister->bu)); ?>"
                                                                readonly>
                                                        </div>

                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bu_id === 'Rapid Rail'): ?>
                                                            <div class="col-md-4 mb-3 form-input" id="lineContainer">
                                                                <label for="line_id"
                                                                    class="form-label require">Line</label>
                                                                <select name="line_id" class="form-control select2"
                                                                    id="line_id" required>
                                                                    <option value="">Select Line</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lineData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($line->id)); ?>"
                                                                            <?php if($legalregister->line_id == $line->id): ?> selected <?php endif; ?>>
                                                                            <?php echo e($line->line_name); ?>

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

                                                            <div class="col-md-4 mb-3 form-input" id="typeContainer">
                                                                <label for="type_id"
                                                                    class="form-label require">Type</label>
                                                                <select name="type_id" id="type_id"
                                                                    class="form-control select2">
                                                                    <option value="">Select Type</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4 mb-3 form-input"
                                                                id="subLocationContainer">
                                                                <label for="sub_location_id"
                                                                    class="form-label require">Sub Location</label>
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
                                                                    <option value="">Select Location</option>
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
                                                                class="form-label">Department</label>
                                                            <input type="text" class="form-control"
                                                                id="send_to_department"
                                                                value="<?php echo e(getDepartmentName($legalregister->send_to_department)); ?>"
                                                                readonly>
                                                        </div>

                                                        <div class="col-md-4 mb-3 form-input">
                                                            <label for="non_conformance" class="form-label require">Non
                                                                Conformance</label>
                                                            <select name="non_conformance" id="non_conformance"
                                                                style="width: 100%" class="form-control select2">
                                                                <option value="">Select Non-Conformance</option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $nonconformance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nonconformance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e(encryptId($nonconformance->id)); ?>"
                                                                        <?php if($nonconformance->id == $legalregister->non_conformance): ?> selected <?php endif; ?>>
                                                                        <?php echo e($nonconformance->non_conformance); ?>

                                                                    </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </div>


                                                        <div class="col-md-4 mb-3 form-input">
                                                            <label for="remark"
                                                                class="form-label require">Remark</label>
                                                            <input type="text" name="remark" class="form-control"
                                                                id="remark" value="<?php echo e($legalregister->remark); ?>"
                                                                required>
                                                        </div>

                                                        <div class="col-md-4 form-input">
                                                            <label for="issued_by_id" class="form-label require">Issued
                                                                by</label>
                                                            <input type="text" name="issued_by_id"
                                                                class="form-control" id="issued_by_id"
                                                                value="<?php echo e(getusername($legalregister->issued_by_id)); ?>"
                                                                readonly required>
                                                        </div>


                                                        <div class="col-md-4 form-input">
                                                            <label for="issue_date " class="form-label require">Issue
                                                                Date</label>
                                                            <div class="input-group">
                                                                <input type="text" name="issue_date"
                                                                    class="form-control" id="issue_date"
                                                                    value="<?php echo e(todaydate()); ?>" required>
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
                                                                    class="form-control date-start-today"
                                                                    id="targeted_date"
                                                                    value="<?php echo e(displaydateformat($legalregister->targeted_date)); ?>"
                                                                    required>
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
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <label for="uploads" class="form-label require">Document
                                                upload</label>
                                            <div class="btn btn-primary btn-sm addImage">Add More</div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="legal_register_act_id"
                                        value="<?php echo e($legalregister->legal_register_act_id); ?>">


                                    <div class="row fileuploadrow">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legalregisterUploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <div class="col-md-3">
                                                <input type="hidden" name="upload_id[]" value="<?php echo e($upload->id); ?>">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-preview img-thumbnail" data-trigger="fileinput"
                                                        style="width: 200px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                        <a href="<?php echo e(asset('storage/uploads/legal_register/' . $upload->file_name)); ?>"
                                                            target="_blank"
                                                            class="file-link"><?php echo e($upload->file_original_name); ?></a>

                                                    </div>

                                                    <div style="display: inline-block; float:left; margin-right:5px;">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upload->file_path): ?>
                                                            <span
                                                                class="btn btn-sm btn-danger deleteFilecheck">Remove</span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        <span class="btn-file" style="display: inline-block;">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upload->file_path): ?>
                                                                <span class="btn btn-sm btn-warning">Change</span>
                                                            <?php else: ?>
                                                                <span class="btn btn-sm btn-primary fileinput-new">Upload
                                                                    attachment</span>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <input type="file" name="evidence_upload[]"
                                                                class="initialfilerequire image-font-size"
                                                                accept="application/pdf"
                                                                data-msg-accept="Accepts only pdf files"
                                                                data-msg-required="Please upload a file"
                                                                onchange="validatePdfType(this)">
                                                        </span>
                                                    </div>
                                                </div>
                                                <p class="upload-mini-txt image-font-size">Accepts only pdf files</p>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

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


                                    <div class="col-md-12">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Remarks</label>
                                            <textarea name="remarks" id="remarks" rows="3" class="form-control"><?php echo e($legalregister->remarks); ?></textarea>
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
                            </div>
                        </div>
                    </div>

                    </form>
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
            const selectedLocationId = '<?php echo e($legalregister->main_location_id); ?>';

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

            function fetchLocations(main_bu_id, selectedLocationId = null) {
                const selectedText = $("#main_bu_id option:selected").text().trim();

                if (selectedText === "PMB") {
                    $("#main_location_id").empty().append('<option value="">Select Location</option>');
                    return;
                }

                if (main_bu_id) {
                    $.ajax({
                        url: '<?php echo e(admin_url('legal-register/legal-register-form/get-mainlocation')); ?>',
                        type: "GET",
                        data: {
                            main_bu_id: main_bu_id
                        },
                        success: function(response) {
                            $("#main_location_id").empty().append(
                                '<option value="">Select Location</option>');
                            if (response.Mainlocations && response.Mainlocations.length > 0) {
                                $.each(response.Mainlocations, function(index, location) {
                                    const isSelected = (selectedLocationId == location.id) ?
                                        'selected' : '';
                                    $("#main_location_id").append(
                                        `<option value="${location.id}" ${isSelected}>${location.location_name}</option>`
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

            let encryptedMainBuId = $("#main_bu_id").val();
            fetchLocations(encryptedMainBuId, selectedLocationId);
            toggleLineOrLocation();

            $("#main_bu_id").on("change", function() {
                let selectedBuId = $(this).val();
                fetchLocations(selectedBuId);
                toggleLineOrLocation();
            });
        });

        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });

            $('#department').select2({
                placeholder: 'Select Department(s)',
                allowClear: true
            });

            let isProgrammatic = false;
            $('#department').on('select2:select', function(e) {
                if (e.params.data.id === 'all' && !isProgrammatic) {
                    isProgrammatic = true;
                    const allVals = $('#department option')
                        .filter((i, opt) => $(opt).val() !== 'all')
                        .map((i, opt) => $(opt).val()).get();
                    $('#department').val(allVals).trigger('change');
                    isProgrammatic = false;
                }
            });

            $('#department').on('select2:unselect', function(e) {
                if (e.params.data.id === 'all' && !isProgrammatic) {
                    isProgrammatic = true;
                    $('#department').val(null).trigger('change');
                    isProgrammatic = false;
                }
            });

            $.validator.addMethod("pattern", function(value, element, param) {
                if (this.optional(element)) return true;
                return new RegExp(param).test(value);
            }, "Invalid format.");

            var html =
                '<div class="col-md-3 form-input">' +
                '<div class="fileinput fileinput-new" data-provides="fileinput">' +
                '<div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"></div>' +
                '<div style="display: inline-block; float:left; margin-right:5px;">' +
                '<span class="btn-file" style="display: inline-block;">' +
                '<span class="btn btn-sm btn-primary fileinput-new">Select PDF</span>' +
                '<span class="btn btn-sm btn-warning fileinput-exists">Change</span>' +
                '<input type="file" name="evidence_upload[]" class="initialfilerequire image-font-size" accept="application/pdf" data-msg-accept="Accepts only PDF files" onchange="validatePdfType(this)">' +
                '</span>' +
                '<span class="btn btn-sm btn-danger ms-2 deleteFile">Delete</span>' +
                '</div></div><p class="upload-mini-txt image-font-size">Accepts only PDF files</p></div>';

            $('.addImage').click(function() {
                var count = $('.fileuploadrow .col-md-3').length;
                if (count >= 5) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Limit Reached',
                        text: 'You can upload a maximum of 5 attachments per action plan.',
                    });
                    return;
                }
                $('.fileuploadrow').append(html);

                $('.initialfilerequire').last().rules('add', {
                    required: true,
                    accept: "application/pdf",
                    messages: {
                        required: "Upload is required",
                        accept: "Only PDF files are allowed"
                    }
                });
            });

            $(document).on('click', '.deleteFilecheck', function(e) {
                if ($('.fileuploadrow .col-md-3').length > 1) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "Do you really want to delete this row?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $(this).closest('.col-md-3').remove();
                            Swal.fire(
                                'Deleted!',
                                'The row has been deleted.',
                                'success'
                            );
                        }
                    });
                } else {
                    Swal.fire(
                        'Minimum one row is required!'
                    );
                }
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
                        Swal.fire('Removed!', 'The attachment has been removed.', 'success');
                    }
                });
            });

            $(document).on('change', 'input[type="file"]', function(event) {
                var input = event.target;
                var reader = new FileReader();
                var previewContainer = $(input).closest('.fileinput').find('.fileinput-preview');

                if (input.files && input.files[0]) {
                    reader.onload = function(e) {
                        previewContainer.html('<img src="' + e.target.result +
                            '" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            });

            $.validator.addMethod("pattern", function(value, element, param) {
                if (this.optional(element)) {
                    return true;
                }
                let regex = typeof param === "string" ? new RegExp(param) : param;
                return regex.test(value);
            }, "Invalid format.");

            $(document).ready(function() {
                var selectedLineId = '<?php echo e($legalregister->line_id ?? ''); ?>';
                var selectedTypeId = '<?php echo e($legalregister->type_id ?? ''); ?>';
                var selectedSubLocationId = '<?php echo e($legalregister->sub_location_id ?? ''); ?>';
                var selectedLocationId = '<?php echo e($legalregister->location_id ?? ''); ?>';
                var bu_id = '<?php echo e(encryptId(Auth::user()->bu_id)); ?>';
                var bu_name = '<?php echo e($bu_id); ?>';


                if (bu_name !== 'Rapid Rail') {
                    $.ajax({
                        url: '<?php echo e(admin_url('legal-register/legal-register-form/get-location')); ?>',
                        type: "GET",
                        data: {
                            bu_id: bu_id
                        },
                        success: function(response) {
                            $("#location_id").empty().append(
                                '<option value="">Select Location</option>');
                            if (response.locations && response.locations.length > 0) {
                                $.each(response.locations, function(index, location) {
                                    $("#location_id").append(
                                        `<option value="${location.id}" ${location.id == selectedLocationId ? 'selected' : ''}>${location.location_name}</option>`
                                    );
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                }

                if (bu_name === 'Rapid Rail') {
                    if (selectedLineId) {
                        $('#line_id').val('<?php echo e(encryptId($legalregister->line_id)); ?>').trigger('change');

                        $.ajax({
                            url: '<?php echo e(admin_url('legal-register/legal-register-form/type-list')); ?>/' +
                                selectedLineId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#type_id').empty().append(
                                    '<option value="">Select Type</option>');
                                $.each(data, function(key, value) {
                                    $('#type_id').append(
                                        `<option value="${value.id}" ${value.id == selectedTypeId ? 'selected' : ''}>${value.name}</option>`
                                    );
                                });

                                if (selectedTypeId) {
                                    $.ajax({
                                        url: '<?php echo e(admin_url('legal-register/legal-register-form/sub-location')); ?>/' +
                                            selectedTypeId,
                                        type: 'GET',
                                        dataType: 'json',
                                        success: function(data) {
                                            $('#sub_location_id').empty().append(
                                                '<option value="">Select Sub Location</option>'
                                            );
                                            $.each(data, function(key, value) {
                                                $('#sub_location_id')
                                                    .append(
                                                        `<option value="${value.id}" ${value.id == selectedSubLocationId ? 'selected' : ''}>${value.sub_location_name}</option>`
                                                    );
                                            });
                                        }
                                    });
                                }
                            }
                        });
                    }
                }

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
                                    $('#type_id').append(
                                        `<option value="${value.id}">${value.name}</option>`
                                    );
                                });
                                $('#type_id').trigger('change');
                            }
                        });
                    } else {
                        $('#type_id').empty().append('<option value="">Select Type</option>');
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
                                    $('#sub_location_id').append(
                                        `<option value="${value.id}">${value.sub_location_name}</option>`
                                    );
                                });
                            }
                        });
                    } else {
                        $('#sub_location_id').empty().append(
                            '<option value="">Select Sub Location</option>');
                    }
                });
            });

            $(document).ready(function() {

                $.validator.addMethod("regex", function(value, element, regexp) {
                    var re = new RegExp(regexp);
                    return this.optional(element) || re.test(value);
                }, "Invalid format.");

                $("#legalregister_edit").validate({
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
                            regex: "^[a-zA-Z0-9\\s\\-_'()]+$"
                        },
                        summery_item: {
                            required: true,
                            minlength: 3,
                            maxlength: 5000,
                            regex: "^[a-zA-Z0-9\\s\\-_'()]+$"
                        },
                        main_bu_id: {
                            required: true
                        },
                        "department[]": {
                            required: true
                        },
                        remarks: {
                            required: true,
                            minlength: 3,
                            maxlength: 5000,
                            regex: "^[a-zA-Z0-9\\s\\-_'()]+$"
                        },
                        remark: {
                            required: function() {
                                return $('select[name="non_conformance"]').val() !== "";
                            },
                            minlength: 3,
                            maxlength: 5000,
                            regex: "^[a-zA-Z0-9\\s\\-_'()]+$"
                        },
                        issue_date: {
                            required: true
                        },
                        targeted_date: {
                            required: function() {
                                return $('select[name="non_conformance"]').val() !== "";
                            }
                        },
                        non_conformance: {
                            required: function() {
                                return $('select[name="remark"]').val() !== "";
                            }
                        },
                        line_id: {
                            required: function() {
                                return $('#line_id').is(':visible');
                            }
                        },
                        type_id: {
                            required: function() {
                                return $('#type_id').is(':visible');
                            }
                        },
                        sub_location_id: {
                            required: function() {
                                return $('#sub_location_id').is(':visible');
                            }
                        },
                        location_id: {
                            required: function() {
                                return $('#location_id').is(':visible');
                            }
                        }
                    },

                    messages: {
                        part: {
                            required: "Part is required.",
                            maxlength: "Maximum 5 characters allowed.",
                            regex: "Only alphanumeric characters allowed."
                        },
                        section: {
                            required: "Section is required.",
                            minlength: "At least 3 characters.",
                            maxlength: "Maximum 100 characters.",
                            regex: "Only valid characters allowed."
                        },
                        summery_item: {
                            required: "Summary item is required.",
                            minlength: "At least 3 characters.",
                            maxlength: "Maximum 5000 characters.",
                            regex: "Only valid characters allowed."
                        },
                        main_bu_id: "Please select the Business Unit.",
                        "department[]": "Please select at least one department.",
                        remarks: {
                            required: "Remarks are required.",
                            minlength: "At least 3 characters.",
                            maxlength: "Maximum 5000 characters.",
                            regex: "Only valid characters allowed."
                        },
                        remark: {
                            required: "Please enter a remark.",
                            minlength: "At least 3 characters.",
                            maxlength: "Maximum 5000 characters.",
                            regex: "Only valid characters allowed."
                        },
                        issue_date: "Please enter issue date.",
                        targeted_date: "Please enter targeted date.",
                        non_conformance: "Please select non-conformance.",
                        line_id: "Please select a line.",
                        type_id: "Please select a type.",
                        sub_location_id: "Please select a sub location.",
                        location_id: "Please select a location."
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
                        form.submit();
                    },

                    invalidHandler: function(event, validator) {
                        var errors = validator.numberOfInvalids();
                        if (errors) {
                            $('html, body').animate({
                                scrollTop: $(validator.errorList[0].element).offset()
                                    .top - 100
                            }, 600);
                        }
                    }
                });

            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\legal_form\edit.blade.php ENDPATH**/ ?>