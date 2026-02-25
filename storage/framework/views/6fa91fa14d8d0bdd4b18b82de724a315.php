<?php $__env->startSection('title', 'Legal Register Car Approval'); ?>
<?php $__env->startSection('pageurl', admin_url('legal-register/legal-register-car/approval')); ?>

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

                            <li class="breadcrumb-item" aria-current="page">Legal Register </li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Car</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Regsiter CAR Approval</li>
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
                                            <h5 class="card-title">Legal Register CAR Approval</h5>
                                        </div>
                                        <div class="ms-auto">


                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('legal-register/legal-register-car/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                                <div class="p-4 border rounded" style="margin-bottom:15px;">
                                    <div class="row g-3">

                                        <div class="container-bg">
                                            <h5>Legal Register CAR Information</h5>
                                        </div>

                                        <div class="row g-3" style="margin-top: 15px">
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Legal CAR
                                                    ID</label>
                                                <div><?php echo e($legal_car->auto_id); ?></div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Legal Form Auto
                                                    ID</label>
                                                <div><?php echo e($legal_car->legal_form_auto_id); ?></div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Act Name
                                                    </label>
                                                <div><?php echo e(getActname($legal_car->legal_act_name_id)); ?></div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label font-weight-bold">Business
                                                    Unit</label>
                                                <div><?php echo e(getBusinessUnit($legal_car->bu_id)); ?>

                                                </div>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->bu_id == RAPID_RAIL): ?>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Line</label>
                                                    <div><?php echo e(getLineNamebyId($legal_car->line_id)); ?>

                                                    </div>
                                                </div>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Type</label>
                                                    <div><?php echo e(getTypeNamebyId($legal_car->type_id)); ?>

                                                    </div>
                                                </div>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Sub
                                                        Location</label>
                                                    <div>
                                                        <?php echo e(getSubLocationName($legal_car->sub_location_id)); ?>

                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <div class="col-md-4 form-input">
                                                    <label for=""
                                                        class="form-label font-weight-bold">Location</label>
                                                    <div><?php echo e(getLocationName($legal_car->location_id)); ?>

                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Department </label>
                                                <div><?php echo e(getDepartmentname($legal_car->department_id)); ?>

                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Non Conformance
                                                </label>
                                                <div>
                                                    <?php echo e(getNonConformanceName($legal_car->legal_nonConformance_id)); ?>

                                                </div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label for="" class="form-label">Remark</label>
                                                <div><?php echo e($legal_car->legal_remark); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Issued by</label>
                                                <div><?php echo e(getUsername($legal_car->act_issued_by)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Issue Date</label>
                                                <div><?php echo e(Displaydateformat($legal_car->act_issue_date)); ?>

                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Targeted Date</label>
                                                <div>
                                                    <?php echo e(Displaydateformat($legal_car->legal_targeted_date)); ?>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->legal_car_status == LEGAL_CAR_PENDING): ?>

                                    <form action="<?php echo e(admin_url('legal-register/legal-register-car/approval/submit')); ?>"
                                        method="POST" autocomplete="off" id="approval-form" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" id="id"
                                            value="<?php echo e(encryptId($legal_car->id)); ?>">
                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">

                                                <div class="container-bg">
                                                    <h5>Assign Person Information</h5>
                                                </div>

                                                <div class="col-md-4 form-input mb-3">
                                                    <label for="" class="form-label require">Status</label>
                                                    <select name="accept_status" id="accept_status"
                                                        class="form-control select2">
                                                        <option value="">Select Status</option>
                                                        <option value="<?php echo e(encryptId(1)); ?>">Accept</option>
                                                        <option value="<?php echo e(encryptId(2)); ?>">Irrelevent</option>
                                                        <option value="<?php echo e(encryptId(3)); ?>">Duplicate</option>
                                                    </select>
                                                </div>

                                                <div class="accept-container row mb-3">
                                                    <div class="col-md-4 form-input mb-3">
                                                        <label for="" class="form-label require">Assign
                                                            Person</label>
                                                        <select name="pic" id="pic" class="form-control select2">
                                                            <option value="">Select Person</option>

                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 form-input mb-3">
                                                        <label for="" class="form-label require">Target
                                                            Date</label>
                                                        <input type="text" name="pic_targeted_date"
                                                            id="pic_targeted_date" class="form-control">
                                                    </div>
                                                </div>

                                                <div class="other-container row mb-3">
                                                    <div class="row g-3">
                                                        <div class="container-bg"
                                                            style="display: flex; justify-content: space-between; align-items: center;">
                                                            <h5>Uploads</h5>
                                                            <div class="btn btn-warning btn-sm addImage-evidence">Add</div>
                                                        </div>
                                                    </div>

                                                    <div class="row fileuploadrow-evidence">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car_evidance->isEmpty()): ?>
                                                            <div class="col-md-3 form-input">
                                                                <div class="fileinput fileinput-new"
                                                                    data-provides="fileinput">
                                                                    <div class="fileinput-preview img-thumbnail"
                                                                        data-trigger="fileinput"
                                                                        style="width: 200px; height: 150px;">
                                                                    </div>
                                                                    <div
                                                                        style="display: inline-block;float:left;margin-right:5px;">
                                                                        <span class="btn-file"
                                                                            style="display: inline-block;">
                                                                            <span
                                                                                class=" btn btn-sm btn-primary fileinput-new">Upload
                                                                                attachment</span>
                                                                            <a href="#"
                                                                                class="btn btn-sm btn-warning fileinput-exists"
                                                                                data-dismiss="fileinput">Remove</a>

                                                                            <input type="file" name="evidence_upload[]"
                                                                                class="initialfilerequire image-font-size"
                                                                                accept="image/jpeg,image/jpg,image/heif,image/heic"
                                                                                data-msg-accept="Accepts only JPG, JPEG, HEIF, HEIC files"
                                                                                data-msg-required="Please upload photo"
                                                                                onchange="validateFileType(this)">
                                                                        </span>

                                                                        <span
                                                                            class="btn btn-sm btn-danger deleteFile-evidence">Delete</span>

                                                                    </div>
                                                                </div>
                                                                <p class="upload-mini-txt image-font-size">Accepts only
                                                                    JPG,
                                                                    JPEG files</p>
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
                                                        <?php else: ?>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legal_car_evidance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <div class="col-md-3">
                                                                    <input type="hidden" name="upload_id[]"
                                                                        value="<?php echo e($upload->id); ?>">
                                                                    <div class="fileinput fileinput-new"
                                                                        data-provides="fileinput">
                                                                        <div class="fileinput-preview img-thumbnail"
                                                                            data-trigger="fileinput"
                                                                            style="width: 200px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg'])): ?>
                                                                                <img src="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                                                    alt="Uploaded Image"
                                                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                            <?php else: ?>
                                                                                <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                                                    target="_blank"
                                                                                    download="<?php echo e($upload->file_original_name); ?>"
                                                                                    class="file-link"><?php echo e($upload->file_original_name); ?></a>
                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        </div>

                                                                        <div
                                                                            style="display: inline-block; float:left; margin-right:5px;">
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upload->file_path): ?>
                                                                                <span
                                                                                    class="btn btn-sm btn-danger deleteFile-evidence">Delete</span>
                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            <span class="btn-file"
                                                                                style="display: inline-block;">
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upload->file_path): ?>
                                                                                    <span
                                                                                        class="btn btn-sm btn-warning">Change</span>
                                                                                <?php else: ?>
                                                                                    <span
                                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                        attachment</span>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                <input type="file"
                                                                                    name="evidence_upload[]"
                                                                                    class="image-font-size"
                                                                                    accept="image/jpeg,image/jpg,image/heif,image/heic"
                                                                                    data-msg-accept="Accepts only JPG, JPEG, HEIF, HEIC files"
                                                                                    data-msg-required="Please upload a file"
                                                                                    onchange="validateFileType(this)">
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <p class="upload-mini-txt image-font-size">Accepts only
                                                                        JPG, JPEG files</p>
                                                                </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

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

                                                <div class="col-md-12 form-input mb-3">
                                                    <label for="" class="form-label require">Remarks</label>
                                                    <textarea name="remarks" id="remarks" rows="3" class="form-control"></textarea>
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
                                <?php else: ?>
                                    <input type="hidden" name="id" id="id"
                                        value="<?php echo e(encryptId($legal_car->id)); ?>">
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Assign Person Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input mb-3">
                                                <label for="" class="form-label">Status</label>
                                                <p><?php echo e(getAcceptStatus($legal_car->accept_status)); ?></p>

                                            </div>

                                            <div class="row mb-3 <?php echo e($legal_car->accept_status == 1 ? '' : 'd-none'); ?>">
                                                <div class="col-md-4 form-input mb-3">
                                                    <label for="" class="form-label">Assign
                                                        Person</label>
                                                    <p><?php echo e(getUserName($legal_car->pic)); ?></p>

                                                </div>
                                                <div class="col-md-4 form-input mb-3">
                                                    <label for="" class="form-label">Target
                                                        Date</label>
                                                    <p><?php echo e(Displaydateformat($legal_car->pic_targeted_date)); ?></p>
                                                </div>
                                            </div>

                                            <div class="row mb-3 <?php echo e($legal_car->accept_status == 1 ? 'd-none' : ''); ?>">
                                                <div class="row g-3">
                                                    <div class="container-bg"
                                                        style="display: flex; justify-content: space-between; align-items: center;">
                                                        <h5>Uploads</h5>
                                                    </div>
                                                </div>

                                                <div class="row" style="margin-bottom:15px;">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legal_car_evidance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <div class="col-md-3 mb-3 d-flex flex-column">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    style="width: 200px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                                    <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                                        target="_blank">
                                                                        <img src="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                                            alt="Uploaded Image"
                                                                            style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                    </a>

                                                                </div>
                                                            <?php else: ?>
                                                                <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name)); ?>"
                                                                    target="_blank"
                                                                    download="<?php echo e($upload->file_original_name); ?>"
                                                                    class="file-link">
                                                                    <?php echo e($upload->file_original_name); ?>

                                                                </a>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label">Remarks</label>
                                                <p><?php echo e($legal_car->remarks); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($status_log) > 0): ?>

                                    <div class="container-bg">
                                        <h5>Approval Log</h5>
                                    </div>
                                    <table class="table table-bordered table-hover table-striped align-middle mb-3">
                                        <thead class="table-primary">
                                            <tr>
                                                <th scope="col">Sno</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action Taken By</th>
                                                <th scope="col">Remarks</th>
                                                <th scope="col">Action Taken At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $i = 1;
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $status_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <tr>
                                                    <td><?php echo e($i); ?></td>
                                                    <td><?php echo DisplayLegalCARStatus($status->legal_car_status); ?></td>
                                                    <td><?php echo e(getusername($status->created_by)); ?></td>
                                                    <td><?php echo e($status->remarks); ?></td>
                                                    <td><?php echo e(displaydateformat($status->created_at)); ?></td>
                                                </tr>
                                                <?php
                                                    $i++;
                                                ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tbody>
                                    </table>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->legal_car_status == LEGAL_CAR_RES_ACTION_PENDING): ?>
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Responsible Person Action</h5>
                                            </div>
                                            <form
                                                action="<?php echo e(admin_url('legal-register/legal-register-car/resAction/submit')); ?>"
                                                method="POST" autocomplete="off" id="res_action_form"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>

                                                <input type="hidden" name="id" id="id"
                                                    value="<?php echo e(encryptId($legal_car->id)); ?>">

                                                <div class="col-md-4 form-input mb-3">

                                                    <div class="col-md-12">
                                                        <div class="form-check-inline">
                                                            <input class="res_action form-check-input" type="radio"
                                                                value="<?php echo e(encryptId(1)); ?>" id="res_accept"
                                                                name="res_action">
                                                            <label class="" for="res_accept">
                                                                Accept
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <input class="res_action form-check-input" type="radio"
                                                                value="<?php echo e(encryptId(2)); ?>" id="res_reject"
                                                                name="res_action">
                                                            <label class="" for="res_reject">
                                                                Reject
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['res_action'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="text-danger"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <div class="col-md-12 form-input mb-3">
                                                    <label for="" class="form-label require">Remarks</label>
                                                    <textarea name="res_action_remarks" id="res_action_remarks" rows="3" class="form-control"></textarea>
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
                                <?php elseif(
                                    $legal_car->legal_car_status != LEGAL_CAR_PENDING &&
                                        $legal_car->legal_car_status != LEGAL_CAR_IRRELEVENT &&
                                        $legal_car->legal_car_status != LEGAL_CAR_DUPLICATE): ?>
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Responsible Person Action</h5>
                                            </div>

                                            <p><?php echo e($legal_car->res_action == 1 ? 'Accepted' : 'Rejected'); ?></p>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label">Remarks</label>
                                                <p><?php echo e($legal_car->res_action_remarks); ?></p>
                                            </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    $legal_car->legal_car_status == LEGAL_CAR_RES_ACCEPT ||
                                        $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_REJECTED): ?>

                                    <form action="<?php echo e(admin_url('legal-register/legal-register-car/resFeedback/submit')); ?>"
                                        method="POST" autocomplete="off" id="resFeedback_form"
                                        enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>

                                        <input type="hidden" name="id" id="id"
                                            value="<?php echo e(encryptId($legal_car->id)); ?>">

                                        <div class="row mb-3">
                                            <div class="row g-3">
                                                <div class="container-bg"
                                                    style="display: flex; justify-content: space-between; align-items: center;">
                                                    <h5>Uploads</h5>
                                                    <div class="btn btn-warning btn-sm addImage-resAction">Add</div>
                                                </div>
                                            </div>

                                            <div class="row fileuploadrow-resAction">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car_resAction->isEmpty()): ?>
                                                    <div class="col-md-3 form-input">
                                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                            </div>
                                                            <div
                                                                style="display: inline-block;float:left;margin-right:5px;">
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span
                                                                        class=" btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <a href="#"
                                                                        class="btn btn-sm btn-warning fileinput-exists"
                                                                        data-dismiss="fileinput">Remove</a>

                                                                    <input type="file" name="resAction_upload[]"
                                                                        class="initialfilerequire image-font-size"
                                                                        accept="image/jpeg,image/jpg,image/heif,image/heic"
                                                                        data-msg-accept="Accepts only JPG, JPEG, HEIF, HEIC files"
                                                                        data-msg-required="Please upload photo"
                                                                        onchange="validateFileType(this)">
                                                                </span>

                                                                <span
                                                                    class="btn btn-sm btn-danger deleteFile-resAction">Delete</span>

                                                            </div>
                                                        </div>
                                                        <p class="upload-mini-txt image-font-size">Accepts only
                                                            JPG,
                                                            JPEG files</p>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['resAction_upload[]'];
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
                                                <?php else: ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legal_car_resAction; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <div class="col-md-3">
                                                            <input type="hidden" name="upload_id[]"
                                                                value="<?php echo e($upload->id); ?>">
                                                            <div class="fileinput fileinput-new"
                                                                data-provides="fileinput">
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    data-trigger="fileinput"
                                                                    style="width: 200px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg'])): ?>
                                                                        <img src="<?php echo e(asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name)); ?>"
                                                                            alt="Uploaded Image"
                                                                            style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                    <?php else: ?>
                                                                        <a href="<?php echo e(asset('storage/uploads/legeal_register/legal_car/responsible_person_upload/' . $upload->file_name)); ?>"
                                                                            target="_blank"
                                                                            download="<?php echo e($upload->file_original_name); ?>"
                                                                            class="file-link"><?php echo e($upload->file_original_name); ?></a>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </div>

                                                                <div
                                                                    style="display: inline-block; float:left; margin-right:5px;">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upload->file_path): ?>
                                                                        <span
                                                                            class="btn btn-sm btn-danger deleteFile-resAction">Delete</span>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    <span class="btn-file" style="display: inline-block;">
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upload->file_path): ?>
                                                                            <span
                                                                                class="btn btn-sm btn-warning">Change</span>
                                                                        <?php else: ?>
                                                                            <span
                                                                                class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                attachment</span>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        <input type="file" name="resAction_upload[]"
                                                                            class="image-font-size"accept="image/jpeg,image/jpg,image/heif,image/heic"
                                                                            data-msg-accept="Accepts only JPG, JPEG, HEIF, HEIC files"
                                                                            data-msg-required="Please upload a file"
                                                                            onchange="validateFileType(this)">
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <p class="upload-mini-txt image-font-size">Accepts only
                                                                JPG, JPEG files</p>
                                                        </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['resAction_upload[]'];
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

                                        <div class="col-md-12 form-input mb-3">
                                            <label for="" class="form-label require">Remarks</label>
                                            <textarea name="res_feedback_remarks" id="res_feedback_remarks" rows="3" class="form-control"></textarea>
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
                                <?php elseif(
                                    $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_PENDING ||
                                        $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED): ?>
                                    <div class="row mb-3">
                                        <div class="row g-3">
                                            <div class="container-bg"
                                                style="display: flex; justify-content: space-between; align-items: center;">
                                                <h5>Uploads</h5>
                                            </div>
                                        </div>

                                        <div class="row fileuploadrow-resAction">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legal_car_resAction; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <div class="col-md-3">
                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                        <div class="fileinput-preview img-thumbnail"
                                                            data-trigger="fileinput"
                                                            style="width: 200px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg'])): ?>
                                                                <img src="<?php echo e(asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name)); ?>"
                                                                    alt="Uploaded Image"
                                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                            <?php else: ?>
                                                                <a href="<?php echo e(asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name)); ?>"
                                                                    target="_blank"
                                                                    download="<?php echo e($upload->file_original_name); ?>"
                                                                    class="file-link"><?php echo e($upload->file_original_name); ?></a>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    </div>

                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="col-md-12 form-input mb-3">
                                        <label for="" class="form-label require">Remarks</label>
                                        <p><?php echo e($legal_car->res_feedback_remarks); ?></p>
                                    </div>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_PENDING): ?>
                                    <form
                                        action="<?php echo e(admin_url('legal-register/legal-register-car/finalapproval/submit')); ?>"
                                        method="POST" autocomplete="off" id="Final_approval_form"
                                        enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" id="id"
                                            value="<?php echo e(encryptId($legal_car->id)); ?>">
                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">

                                                <div class="container-bg">
                                                    <h5>Final Approval</h5>
                                                </div>

                                                <div class="col-md-12 form-input mb-3">
                                                    <label for="" class="form-label require">Remarks</label>
                                                    <textarea name="final_remarks" id="final_remarks" rows="3" class="form-control"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mt-2 mb-3 text-end">
                                                <hr>
                                                <button type="submit" data-bs-toggle="tooltip" name="action"
                                                    value="reject" class="btn reject-btn" title="Reject">Reject</button>

                                                <button type="submit" name="action" value="approve"
                                                    class="btn approve-btn" data-bs-toggle="tooltip"
                                                    title="Approve">Approve</button>
                                            </div>
                                        </div>
                                    </form>
                                <?php elseif($legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED): ?>
                                    <input type="hidden" name="id" id="id"
                                        value="<?php echo e(encryptId($legal_car->id)); ?>">
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Final Approval</h5>
                                            </div>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label">Remarks</label>
                                                <p><?php echo e($legal_car->final_remarks); ?></p>
                                            </div>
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
    <!--end row-->
    </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        flatpickr("#pic_targeted_date", {
            dateFormat: "d-m-Y",
            minDate: "today",
            maxDate: "<?php echo e(Displaydateformat($legal_car->legal_targeted_date)); ?>"
        });

        $(document).ready(function() {

            $('#pic').select2({
                ajax: {
                    url: "<?php echo e(admin_url('legal-register/legal-register-car/employee-list')); ?>",
                    dataType: 'json',
                    delay: 250,
                    type: 'GET',
                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    id: item.id,
                                    text: item.text
                                };
                            })
                        };
                    }
                },
                placeholder: 'Select Reported by',
                minimumInputLength: 3
            });

        });

        $(document).ready(function() {

            $('.accept-container').hide();
            $('.other-container').hide();

            $('#accept_status').on('change', function() {
                let selectedValue = $(this).val();

                if (selectedValue === '<?php echo e(encryptId(1)); ?>') {
                    $('.accept-container').slideDown();
                    $('.other-container').slideUp();
                } else {
                    $('.accept-container').slideUp();
                    $('.other-container').slideDown();

                }
            });

            var html_evidance =
                '<div class="col-md-3 form-input"><div class="fileinput fileinput-new" data-provides="fileinput"><div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"></div><div>\n\n\<div style="display: inline-block;float:left;margin-right:5px;"><span class="btn-file" style="display: inline-block;"><span class="btn-file"><span class=" btn btn-sm btn-primary fileinput-new">Upload Attachment</span><span class="btn btn-sm btn-warning fileinput-exists">Change</span><input type="file" name="evidence_upload[]"  accept="image/jpeg,image/jpg,image/heif,image/heic" data-msg-accept="Accepts only JPG, JPEG, HEIF, HEIC files"  class="image-font-size" onchange="validateFileType(this)"> </span></span><span class="btn btn-sm btn-danger deleteFile-evidence ms-2">Delete</span></div></div></div><p class="upload-mini-txt image-font-size">Accepts only JPG, JPEG, HEIF, HEIC files</p></div>';

            $('.addImage-evidence').click(function() {
                var count = $('.fileuploadrow-evidence .col-md-3').length;
                if (count >= 4) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Limit Reached',
                        text: 'You can upload a maximum of 4 attachments per action plan.',
                    });
                    return false;
                }

                if (count < 4) {
                    $('.fileuploadrow-evidence').append(html_evidance);
                }
            });

            $(document).on('click', '.deleteFile-evidence', function(e) {
                e.preventDefault();

                const totalEvidence = $('.deleteFile-evidence').length;

                if (totalEvidence <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Minimum Required',
                        text: 'At least one evidence file is required.'
                    });
                    return;
                }

                const $button = $(this);

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you want to delete this evidence?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $button.closest('.col-md-3').slideUp(300, function() {
                            $(this).remove();
                        });
                    }
                });

                return false;
            });

            var html_resAction =
                '<div class="col-md-3 form-input"><div class="fileinput fileinput-new" data-provides="fileinput"><div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"></div><div>\n\n\<div style="display: inline-block;float:left;margin-right:5px;"><span class="btn-file" style="display: inline-block;"><span class="btn-file"><span class=" btn btn-sm btn-primary fileinput-new">Upload Attachment</span><span class="btn btn-sm btn-warning fileinput-exists">Change</span><input type="file" name="resAction_Upload[]"  accept="image/jpeg,image/jpg,image/heif,image/heic" data-msg-accept="Accepts only JPG, JPEG, HEIF, HEIC files"  class="image-font-size" onchange="validateFileType(this)"> </span></span><span class="btn btn-sm btn-danger deleteFile-resAction ms-2">Delete</span></div></div></div><p class="upload-mini-txt image-font-size">Accepts only JPG, JPEG, HEIF, HEIC files</p></div>';

            $('.addImage-resAction').click(function() {
                var count = $('.fileuploadrow-resAction .col-md-3').length;
                if (count >= 4) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Limit Reached',
                        text: 'You can upload a maximum of 4 attachments per action plan.',
                    });
                    return false;
                }

                if (count < 4) {
                    $('.fileuploadrow-resAction').append(html_resAction);
                }
            });

            $(document).on('click', '.deleteFile-resAction', function(e) {
                e.preventDefault();

                const totalResAction = $('.deleteFile-resAction').length;

                if (totalResAction <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Minimum Required',
                        text: 'At least one file is required.'
                    });
                    return;
                }

                const $button = $(this);

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you want to delete this ?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $button.closest('.col-md-3').slideUp(300, function() {
                            $(this).remove();
                        });
                    }
                });

                return false;
            });

            $('#approval-form').validate({
                rules: {
                    accept_status: {
                        required: true
                    },
                    pic: {
                        required: true
                    },
                    pic_targeted_date: {
                        required: true
                    },
                    'evidence_upload[]': {
                        required: true
                    },
                    remarks: {
                        required: true
                    },
                },
                messages: {
                    accept_status: "Please select the Status.",
                    pic: "Please Select Responsible Person.",
                    pic_targeted_date: "Please Select Targeted Date.",
                    'evidence_upload[]': "Please Upload Attachment.",
                    remarks: "Please Enter Remarks.",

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
                }
            });

            $('#res_action_form').validate({
                rules: {
                    res_action: {
                        required: true
                    },
                    res_action_remarks: {
                        required: true
                    },
                },
                messages: {
                    res_action: "Please select the Status.",
                    res_action_remarks: "Please Enter Remarks.",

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
                }
            });

            $('#res_action_form').validate({
                rules: {
                    "resAction_upload[]": {
                        required: true
                    },
                    res_feedback_remarks: {
                        required: true
                    },
                },
                messages: {
                    "resAction_upload[]": "Please Upload Attachment.",
                    res_feedback_remarks: "Please Enter Remarks.",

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
                }
            });

            $('#Final_approval_form').validate({
                rules: {
                    final_remarks: {
                        required: true
                    },
                },
                messages: {
                    final_remarks: "Please Enter Remarks.",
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
                }
            });

        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\legal_car\approval.blade.php ENDPATH**/ ?>