<?php $__env->startSection('title', 'Incident Reporting Edit'); ?>
<?php $__env->startSection('pageurl', admin_url('incident/reporting/list')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info {
            border-radius: 7px;
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:hover {
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:focus {
            color: white;
            background-color: rgb(10, 108, 255);
        }
    </style>
    <style>
        .newhr {
            margin-top: 15px;
            margin-bottom: 15px;
            border-color: white;
        }

        /*.card-header{
                                            color: #fff;
                                            background-color: ##203669;
                                        }*/
        .card-header {
            background-color: #203669 !important;
        }

        .card-link {
            color: #fff;
        }

        .card-header a:hover {
            color: #fff;
        }

        .red {
            color: red;
        }

        .rootUps {
            width: 220%;
            height: 100%;
        }

        .sizeChnRq {
            font-size: 15.5px;
        }

        .sizeChnRqq {
            font-size: 15px;
        }

        .select2-container {
            width: 100% !important;
        }
    </style>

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
                            <li class="breadcrumb-item" aria-current="page">Incident</li>
                            <li class="breadcrumb-item" aria-current="page">Incident Reporting</li>
                            <li class="breadcrumb-item active" aria-current="page">Incident Reporting Edit</li>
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
                                            <h5 class="card-title">Incident Reporting Edit</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('incident/reporting/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="incident_report_edit" novalidate method="POST"
                                    action="<?php echo e(admin_url('incident/reporting/edit/submit')); ?>" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Basic Details</h5>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Event Date</label>
                                                <input type="date" id="eventDate" name="eventDate" class="form-control"
                                                    value="<?php echo e($inc_nodif_data->event_date); ?>">
                                                <span class="text-danger cert_start_date_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <input type="hidden" name="incident_id" value="<?php echo $incident_id; ?>">
                                        <div class="col-md-3">
                                            <div class="form-group clockpicker" data-autoclose="true">
                                                <label class="form-label require">Event Time</label>
                                                <input type="text" class="form-control" name="eventTime"
                                                    value="<?php echo e($inc_nodif_data->event_time); ?>">
                                                <span class="text-danger cert_end_date_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                <select name="cont_company" id="cont_company" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_comp')); ?></option>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($list->id)); ?>"
                                                            <?php if($inc_nodif_data->company_id == $list->id): ?> selected <?php endif; ?>>
                                                            <?php echo e($list->company_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger cont_company_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                <select name="cont_location" id="cont_location"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_loc')); ?></option>

                                                </select>
                                                <span class="text-danger cont_location_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label">Exact Location</label>
                                                <input type="text" name="exactlocation" id='exactlocation'
                                                    class="form-control" placeholder="Enter Exact Location"
                                                    value="<?php echo e($inc_nodif_data->exact_location); ?>">
                                                <span class="text-danger exactlocation_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label require">Event Related to</label>
                                            <span class="add popupwindow btn custom-btn p-0" data-bs-toggle="modal"
                                                data-bs-target="#eventrelatedmodal"><i
                                                    class="fa fa-arrow-down text-primary"></i></span><br>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $event_related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <?php
                                                    $eventRelatedList = !empty($inc_nodif_data->event_related_to_ids)
                                                        ? explode(',', $inc_nodif_data->event_related_to_ids)
                                                        : [];
                                                    $listID = $value->incident_event_id ?? '';
                                                    $listName = $value->incident_event_name ?? '';
                                                    $checked = in_array($listID, $eventRelatedList) ? 'checked' : '';
                                                ?>

                                                <div class="form-check-inline mt-1">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="<?php echo e($listID); ?>" name="eventRelatedTo[]"
                                                        id="eventRelatedCheck<?php echo e($listID); ?>" <?php echo e($checked); ?>>
                                                    <label class="form-check-label"
                                                        for="eventRelatedCheck<?php echo e($listID); ?>">
                                                        <?php echo e($listName); ?>

                                                    </label>
                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            <span class="error eventrelateError"></span>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <label class="form-label require">Event Type</label><br>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $event_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <?php
                                                        $eventTypeList = !empty($inc_nodif_data->event_type_ids)
                                                            ? explode(',', $inc_nodif_data->event_type_ids)
                                                            : [];
                                                        $id = $event->event_type_id;
                                                        $name = $event->event_type_name;
                                                        $checked = in_array($id, $eventTypeList) ? 'checked' : '';
                                                    ?>

                                                    <div class="form-check-inline mt-1">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="<?php echo e($id); ?>" name="eventType[]"
                                                            id="eventTypeCheck<?php echo e($id); ?>" <?php echo e($checked); ?>>
                                                        <label class="form-check-label"
                                                            for="eventTypeCheck<?php echo e($id); ?>">
                                                            <?php echo e($name); ?>

                                                        </label>
                                                    </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                <span class="error eventtypeError"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12 m-b-5">
                                            <label class="form-label require">Event Description</label>
                                            <textarea cols="5" rows="2" class="form-control comment" name="description" id="description"><?php echo e($inc_nodif_data->event_desc); ?></textarea>
                                        </div>
                                        <div class="col-md-12 competency-details">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="mb-0 require">Uploads</label>
                                                <span class="btn btn-xs btn-success addMorcerti ml-2">
                                                    <i class="fa fa-plus-square"></i> Add More
                                                </span>
                                            </div>

                                            <div class="row">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $IncidentPhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <div class="col-md-4 mt-2"> 
                                                        <div class="form-group form-input">
                                                            <div class="fileinput fileinput-new mb-0"
                                                                data-provides="fileinput">
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    data-trigger="fileinput"
                                                                    style="width: 200px; height: 150px;">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Str::endsWith($photo->file_ext, ['jpg', 'jpeg', 'png'])): ?>
                                                                        <img src="<?php echo e(asset('/' .$photo->file_path)); ?>"
                                                                            alt="Attachment">
                                                                    <?php else: ?>
                                                                        <img src="<?php echo e(asset('public/assets/images/file_icon.png')); ?>"
                                                                            alt="File">
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </div>

                                                                <div style="margin-right: 5px;">
                                                                    <span class="btn-file" style="display: inline-block;">
                                                                        <span
                                                                            class="btn btn-sm btn-primary fileinput-new">Upload
                                                                            attachment</span>
                                                                        <span
                                                                            class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                        <input type="file" name="photos[]"
                                                                            class="form-control other_competency_certi"
                                                                            accept="image/*,application/pdf">
                                                                        <p class="mini-txt">Accepts only PDF,
                                                                            DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG
                                                                            files</p>
                                                                    </span>
                                                                    <input type="hidden" name="inc_notify_attach_id[]"
                                                                        value="<?php echo $photo->inc_notify_attach_id; ?>">
                                                                    <input type="hidden" name="other_photo_img[]"
                                                                        value="<?php echo $photo->file_path; ?>">
                                                                </div>
                                                            </div>

                                                            <span class="error fileuploaderror"></span>
                                                        </div>
                                                    </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-12 m-b-5 mt-0">
                                            <label class="form-label require">Immediate Action Taken</label>
                                            <textarea cols="5" rows="2" class="form-control comment" name="immediateAction" id="immediateAction"><?php echo e($inc_nodif_data->immediate_action_taken); ?></textarea>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>Person(s) Involved - Employee</h5>
                                            <button type="button"
                                                class="btn btn-warning btn-sm editPersonInter text-black">
                                                Add
                                            </button>
                                        </div>
                                        <div class="row personInfo table-responsive">
                                            <table class="table table-bordered personInterTable">
                                                <thead>
                                                    <tr>
                                                        <th>Employee Name</th>
                                                        <th>Employee ID</th>
                                                        <th>Designation</th>
                                                        <th>Phone Number</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $i = 0; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $Incidentemployee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr id="RowInterView<?php echo e($i); ?>">
                                                            <td>
                                                                <select class="form-control invesPersonName select2"
                                                                    name="personDatas[<?php echo e($i); ?>][perEmployeeName]"
                                                                    id="empSelect<?php echo e($i); ?>"
                                                                    data-index="<?php echo e($i); ?>">
                                                                    <option value="">Select - Emp
                                                                    </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e($em->user_id); ?>"
                                                                            data-empid="<?php echo e($em->emp_id); ?>"
                                                                            data-role="<?php echo e($em->designation_name); ?>"
                                                                            data-roleid="<?php echo e($em->designation_id); ?>"
                                                                            data-phone="<?php echo e($em->mobile_no); ?>"
                                                                            <?php echo e($em->user_id == $emp->emp_name ? 'selected' : ''); ?>>
                                                                            <?php echo e($em->emp_name); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="hidden"
                                                                    name="personDatas[<?php echo e($i); ?>][incident_notify_person_id]"
                                                                    value="<?php echo $emp->incident_notify_person_id; ?>">
                                                                <input type="text"
                                                                    name="personDatas[<?php echo e($i); ?>][perEmployeeId]"
                                                                    class="form-control personEmpIds"
                                                                    id="personEmpIds<?php echo e($i); ?>"
                                                                    value="<?php echo e($emp->emp_id); ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="personDatas[<?php echo e($i); ?>][personJobTitle]"
                                                                    class="form-control perJobTitle"
                                                                    id="perJobTitle<?php echo e($i); ?>"
                                                                    value="<?php echo e(getUserdesignation($emp->job_title)); ?>"
                                                                    readonly>
                                                                <input type="hidden"
                                                                    name="personDatas[<?php echo e($i); ?>][personJobTitleId]"
                                                                    id="personJobTitleId<?php echo e($i); ?>"
                                                                    value="">
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="personDatas[<?php echo e($i); ?>][personMobile]"
                                                                    class="form-control perMobile"
                                                                    id="perMobile<?php echo e($i); ?>"
                                                                    value="<?php echo e($emp->phone); ?>" readonly>
                                                            </td>
                                                            <td>
                                                                
                                                            </td>
                                                        </tr>
                                                        <?php $i++; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">

                                            <h5>Person(s) Involved - Contractor</h5>

                                            <button type="button"
                                                class="btn btn-warning btn-sm addPersonconInter text-black">
                                                Add
                                            </button>
                                        </div>
                                        <div class="row personInfo">
                                            <div class="col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered personconInterTable"
                                                        id="contractorTable">
                                                        <thead>
                                                            <tr>
                                                                <th>Contractor Name</th>
                                                                <th>Designation</th>
                                                                <th>Phone Number</th>
                                                                <th>Remarks</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($Incidentcontractor)): ?>
                                                            <tbody>
                                                                <?php $i = 0; ?>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $Incidentcontractor; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contractor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <tr id="RowInterView<?php echo e($i); ?>">
                                                                        <td>
                                                                            <input type="hidden"
                                                                                name="personconDatas[<?php echo e($i); ?>][incident_notify_person_id]"
                                                                                value="<?php echo $contractor->incident_notify_person_id; ?>">
                                                                            <input type="text"
                                                                                name="personconDatas[<?php echo e($i); ?>][con_name]"
                                                                                class="form-control con_name"
                                                                                id="con_name<?php echo e($i); ?>"
                                                                                data-index="<?php echo e($i); ?>"
                                                                                value="<?php echo e($contractor->con_name); ?>">
                                                                        </td>
                                                                        <td>
                                                                            <input type="text"
                                                                                name="personconDatas[<?php echo e($i); ?>][DESIGNATION_NAME]"
                                                                                class="form-control DESIGNATION_NAME"
                                                                                id="DESIGNATION_NAME<?php echo e($i); ?>"
                                                                                value="<?php echo e($contractor->job_title); ?>">
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group">
                                                                                <input type="text" maxlength="16"
                                                                                    minlength="10"
                                                                                    name="personconDatas[<?php echo e($i); ?>][personMobile]"
                                                                                    class="form-control perMobile"
                                                                                    id="perMobile<?php echo e($i); ?>"
                                                                                    value="<?php echo e($contractor->phone); ?>">
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text"
                                                                                name="personconDatas[<?php echo e($i); ?>][remarks]"
                                                                                class="form-control remarks"
                                                                                id="remarks<?php echo e($i); ?>"
                                                                                data-index="<?php echo e($i); ?>"
                                                                                value="<?php echo e($contractor->remark); ?>">
                                                                        </td>
                                                                        <td>
                                                                            
                                                                        </td>
                                                                    </tr>
                                                                    <?php $i++; ?>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </tbody>
                                                        <?php else: ?>
                                                            <tbody>
                                                                <tr id="RowInterView0">
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[0][con_name]"
                                                                            class="form-control con_name" id="con_name0"
                                                                            data-index="0">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[0][DESIGNATION_NAME]"
                                                                            class="form-control DESIGNATION_NAME"
                                                                            id="DESIGNATION_NAME0">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" maxlength="16"
                                                                            minlength="10"
                                                                            name="personconDatas[0][personMobile]"
                                                                            class="form-control perMobile"
                                                                            id="perMobile0">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[0][remarks]"
                                                                            class="form-control remarks" id="remarks0"
                                                                            data-index="0">
                                                                    </td>
                                                                    <td></td>
                                                                </tr>
                                                            </tbody>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>Equipment(s) Involved</h5>
                                        </div>
                                        <div id="section_3" class="collapse multi-collapse show"
                                            data-parent="#accordion">
                                            <div class="card-body p-0">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <textarea name="equipmentInvolved" id="equipmentInvolved" class="form-control" rows="3"><?php echo e($inc_nodif_data->equipment_involved); ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>External Agencies</h5>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-3">
                                                <label>Title</label>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Check</label>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Case No.</label>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Other Info</label>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-3">
                                                <label>Police</label>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="Y"
                                                        id="policecheckY" name="police_check"
                                                        <?php echo e($inc_nodif_data->police == 'Y' ? 'checked' : ''); ?>>
                                                    <label class="form-check-label" for="policecheckY">Yes</label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="N"
                                                        id="policecheckN" name="police_check"
                                                        <?php echo e($inc_nodif_data->police == 'N' ? 'checked' : ''); ?>>
                                                    <label class="form-check-label" for="policecheckN">No</label>
                                                </div>
                                                <span class="error idPolicecheck text-danger"></span>
                                            </div>
                                            <div
                                                class="col-md-3 policedivs <?php echo e($inc_nodif_data->police == 'Y' ? '' : 'd-none'); ?>">
                                                <input type="text" name="police_caseno" id="police_caseno"
                                                    class="form-control" value="<?php echo e($inc_nodif_data->police_case_no); ?>">
                                            </div>
                                            <div
                                                class="col-md-3 policedivs <?php echo e($inc_nodif_data->police == 'Y' ? '' : 'd-none'); ?>">
                                                <textarea name="police_otherinifo" id="police_otherinifo" class="form-control" rows="3"><?php echo e($inc_nodif_data->police_other_info); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-3">
                                                <label>Hospital</label>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="Y"
                                                        name="hospital_check"
                                                        <?php echo e($inc_nodif_data->hospital == 'Y' ? 'checked' : ''); ?>>
                                                    <label class="form-check-label" for="hospitalcheckY">Yes</label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="N"
                                                        name="hospital_check"
                                                        <?php echo e($inc_nodif_data->hospital == 'N' ? 'checked' : ''); ?>>
                                                    <label class="form-check-label" for="hospitalcheckN">No</label>
                                                </div>
                                                <span class="error idHospitalcheck text-danger"></span>
                                            </div>
                                            <div
                                                class="col-md-3 hospitaldivs <?php echo e($inc_nodif_data->hospital == 'Y' ? '' : 'd-none'); ?>">
                                                <input type="text" name="hospital_caseno" id="hospital_caseno"
                                                    class="form-control" value="<?php echo e($inc_nodif_data->hospital_case_no); ?>">
                                            </div>
                                            <div
                                                class="col-md-3 hospitaldivs <?php echo e($inc_nodif_data->hospital == 'Y' ? '' : 'd-none'); ?>">
                                                <textarea name="hospital_otherinifo" id="hospital_otherinifo" class="form-control" rows="3"><?php echo e($inc_nodif_data->hospital_other_info); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-3">
                                                <label>Other</label>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="Y"
                                                        name="other_check"
                                                        <?php echo e($inc_nodif_data->other == 'Y' ? 'checked' : ''); ?>>
                                                    <label class="form-check-label" for="othercheckY">Yes</label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="N"
                                                        name="other_check"
                                                        <?php echo e($inc_nodif_data->other == 'N' ? 'checked' : ''); ?>>
                                                    <label class="form-check-label" for="othercheckN">No</label>
                                                </div>
                                                <span class="error idOthercheck text-danger"></span>
                                            </div>
                                            <div
                                                class="col-md-3 otherdivs d-none <?php echo e($inc_nodif_data->other == 'Y' ? '' : 'd-none'); ?>">
                                                <input type="text" name="other_caseno" id="other_caseno"
                                                    class="form-control" value="<?php echo e($inc_nodif_data->other_case_no); ?>">
                                            </div>
                                            <div
                                                class="col-md-3 otherdivs d-none <?php echo e($inc_nodif_data->other == 'Y' ? '' : 'd-none'); ?>">
                                                <textarea name="other_otherinifo" id="other_otherinifo" class="form-control" rows="3"><?php echo e($inc_nodif_data->other_other_info); ?></textarea>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>Event Reported by</h5>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label">Reporter Name</label>
                                                <input type="text" readonly name="obs_reporter" id='obs_reporter'
                                                    class="form-control" value="<?php echo e($username); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="display:none;">
                                            <div class="form-group form-input">
                                                <label class="form-label">Reporter ID </label>
                                                <input type="text" readonly name="obs_reporter_id"
                                                    id='obs_reporter_id' class="form-control"
                                                    value="<?php echo e($user_id); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label">Employee ID</label>
                                                <input type="text" readonly name="reported_icpassno"
                                                    id='reported_icpassno' class="form-control"
                                                    value="<?php echo e($user->emp_id); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="display:none;">
                                            <div class="form-group form-input">
                                                <label class="form-label">Role ID </label>
                                                <input type="text" readonly name="obs_reporter_role_id"
                                                    id='obs_reporter_id' class="form-control"
                                                    value="<?php echo e($user->role); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control" value="<?php echo e($Designation); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="display:none;">
                                            <div class="form-group form-input">
                                                <label class="form-label">Position ID </label>
                                                <input type="text" readonly name="user_desgination_id"
                                                    id='user_desgination_id' class="form-control"
                                                    value="<?php echo e($user->designation_id); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" readonly name="reported_phoneno" id='obs_reporter'
                                                    class="form-control" value="<?php echo e($user->mobile); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input" style="display:none;">
                                                <label class="form-label">Reported Date and Time</label>
                                                <input type="text" readonly name="obs_report_datetime"
                                                    id='obs_reporter' class="form-control"
                                                    value="<?php echo e($currentDateTime); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-center">
                                            <hr>
                                            <input type="hidden" name="action_type" id="action_type" value="1">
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
    <?php $__env->stopSection(); ?>
    <?php $__env->startPush('script'); ?>
        <script type="text/javascript" nonce="projectcab">
            $('.clockpicker').clockpicker({
                autoclose: true
            });
            $(".select2").select2();
            $(document).ready(function() {
                var initialCompanyId = $('#cont_company').val();
                var preselectedLocationId = "<?php echo e(encryptId($inc_nodif_data->specific_location_id) ?? '0'); ?>";
                var preselectedUnitId = "<?php echo e(encryptId($inc_nodif_data->location_id) ?? '0'); ?>";
                var preselectedDepartmentId = "<?php echo e(encryptId($inc_nodif_data->dept_id) ?? '0'); ?>";
                if (initialCompanyId) {
                    fetchLocations(initialCompanyId, preselectedLocationId, function() {
                        var cont_location = preselectedLocationId;
                        fetchUnits(cont_location, preselectedUnitId, function() {
                            var cont_unit = preselectedUnitId;
                            fetchDepartments(cont_unit, preselectedDepartmentId);
                        });
                    });
                }
                $('#cont_company').on('change', function() {
                    var cont_company = $(this).val();
                    fetchLocations(cont_company, preselectedLocationId, function() {
                        $('#cont_location').trigger('change');
                    });
                });
                $('#cont_location').on('change', function() {
                    var cont_location = $(this).val();
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        $('#cont_unit').trigger('change');
                    });
                });
                $('#cont_unit').on('change', function() {
                    var cont_unit = $(this).val();
                    fetchDepartments(cont_unit, preselectedDepartmentId, function() {
                        $('#cont_dept').trigger('change');
                    });
                });

                function fetchLocations(cont_company, preselectedLocationId, callback) {
                    if (cont_company) {
                        $.ajax({
                            url: "<?php echo e(admin_url('location/ajax-list/')); ?>" + cont_company + '/' +
                                preselectedLocationId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_location').empty().append(
                                    '<option value="">Select Location</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedLocationId) ?
                                        'selected' : '';
                                    $('#cont_location').append('<option value="' + value.id + '" ' +
                                        selected + '>' + value.name + '</option>');
                                });
                                if (callback) callback();
                            }
                        });
                    } else {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                    }
                }

                function fetchUnits(cont_location, preselectedUnitId, callback) {
                    if (cont_location) {
                        $.ajax({
                            url: "<?php echo e(admin_url('unit/ajax-list/')); ?>" + cont_location + '/' +
                                preselectedUnitId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedUnitId) ? 'selected' :
                                        '';
                                    $('#cont_unit').append('<option value="' + value.id + '" ' +
                                        selected + '>' + value.name + '</option>');
                                });
                                if (callback) callback();
                            }
                        });
                    } else {
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                    }
                }

                function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
                    if (cont_unit) {
                        $.ajax({
                            url: "<?php echo e(admin_url('department/ajax-list/')); ?>" + cont_unit + '/' +
                                preselectedDepartmentId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_dept').empty().append(
                                    '<option value="">Select Department</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedDepartmentId) ?
                                        'selected' : '';
                                    $('#cont_dept').append('<option value="' + value.id + '" ' +
                                        selected + '>' + value.name + '</option>');
                                });
                                if (callback) callback();
                            }
                        });
                    } else {
                        $('#cont_dept').empty().append('<option value="">Select Department</option>');
                    }
                }
            });
            $(document).on('click', '.addMorcerti', function(e) {
                e.preventDefault();
                let newFields = `
            <div class="col-sm-4 mt-0">
                <span class="float-right removeCertinew"><i class="fa-solid fa-trash"></i></span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="<?php echo e(asset('public/assets/images/photo.png')); ?>" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                <input type="file" name="photos[]" class="form-control other_competency_certi" accept="image/*,application/pdf"><br>
                                <span class="text-danger other_competency_certi_error" style="font-size: 12px;"></span>
                            </span>
                        </div>
                    </div>
                    <span class="error fileuploaderror"></span>
                </div>
            </div>
        `;
                $('.competency-details .row').append(newFields);
            });
            $(document).on('click', '.removeCertinew', function() {
                $(this).closest('.col-sm-4').remove();
            });
            $(document).on('change', '.invesPersonName', function() {
                let index = $(this).data('index');
                let selected = $(this).find('option:selected');

                let empId = selected.data('empid') || '';
                let role = selected.data('role') || '';
                let roleId = selected.data('roleid') || '';
                let phone = selected.data('phone') || '';

                $('#personEmpIds' + index).val(empId);
                $('#perJobTitle' + index).val(role);
                $('#personJobTitleId' + index).val(role);
                $('#perMobile' + index).val(phone);
            });


            $(function() {
                var scntDiv = $('.personInterTable tbody');
                var i = <?php echo e(count($Incidentemployee)); ?>; // Start counter from existing rows count

                // Add row
                $(document).on('click', '.editPersonInter', function() {
                    if (i < 10) {
                        let html = `
                    <tr id="RowInterView${i}">
                        <td>
                            <div>
                                <select class="form-control invesPersonName select2" name="personDatas[${i}][perEmployeeName]" id="empSelect${i}" data-index="${i}">
                                    <option value="">Select - Emp</option>
                                    <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($em->user_id); ?>"
                                            data-empid="<?php echo e($em->emp_id); ?>"
                                            data-role="<?php echo e($em->designation_name); ?>"
                                            data-roleid="<?php echo e($em->designation_id); ?>"
                                            data-phone="<?php echo e($em->mobile_no); ?>">
                                            <?php echo e($em->emp_name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </td>
                        <td>
                            <input type="text" name="personDatas[${i}][perEmployeeId]" class="form-control personEmpIds" id="personEmpIds${i}" readonly>
                        </td>
                        <td>
                            <input type="text" name="personDatas[${i}][personJobTitle]" class="form-control perJobTitle" id="perJobTitle${i}" readonly>
                            <input type="hidden" name="personDatas[${i}][personJobTitleId]" id="personJobTitleId${i}">
                        </td>
                        <td>
                            <input type="text" name="personDatas[${i}][personMobile]" class="form-control perMobile" id="perMobile${i}" readonly>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm delete" data-row="${i}" title="Remove Row">
                                <i class="fa fa-trash"></i>
                            </button>
                            <input type="hidden" name="personDatas[${i}][INCIDENT_NOTIFY_ID]" id="INCIDENT_NOTIFY_ID${i}" value="">
                        </td>
                    </tr>`;

                        scntDiv.append(html);
                        $('#empSelect' + i).select2(); // init Select2
                        i++;
                    } else {
                        alert('Maximum 10 rows allowed');
                    }
                });

                // Delete row
                $(document).on('click', '.delete', function() {
                    let rowId = $(this).data('row');
                    $('#RowInterView' + rowId).remove();
                });

                // Auto-fill details
                $(document).on('change', '.invesPersonName', function() {
                    let index = $(this).data('index');
                    let selected = $(this).find('option:selected');
                    $('#personEmpIds' + index).val(selected.data('empid') || '');
                    $('#perJobTitle' + index).val(selected.data('role') || '');
                    $('#personJobTitleId' + index).val(selected.data('roleid') || '');
                    $('#perMobile' + index).val(selected.data('phone') || '');
                });
            });

            $(document).ready(function() {
                let i = <?php echo e(count($Incidentcontractor)); ?>; // Start from existing count
                const maxRows = 10;
                const tbody = $('#contractorTable tbody');

                $('.addPersonconInter').on('click', function() {
                    if (i < maxRows) {
                        const newRow = `
                <tr id="RowInterView${i}">
                    <td>
                        <input type="text" name="personconDatas[${i}][con_name]"
                            class="form-control con_name"
                            id="con_name${i}" data-index="${i}">
                    </td>
                    <td>
                        <input type="text" name="personconDatas[${i}][DESIGNATION_NAME]"
                            class="form-control DESIGNATION_NAME"
                            id="DESIGNATION_NAME${i}">
                    </td>
                    <td>
                        <div class="input-group">
                            <input type="text" maxlength="16" minlength="10"
                                name="personconDatas[${i}][personMobile]"
                                class="form-control perMobile"
                                id="perMobile${i}">
                        </div>
                    </td>
                    <td>
                        <input type="text" name="personconDatas[${i}][remarks]"
                            class="form-control remarks"
                            id="remarks${i}" data-index="${i}">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm deleteContractor"
                                data-index="${i}" title="Remove Row">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>`;

                        tbody.append(newRow);
                        i++;
                    } else {
                        alert(`Maximum ${maxRows} contractors allowed`);
                    }
                });

                // Delete row
                $(document).on('click', '.deleteContractor', function() {
                    const rowIndex = $(this).data('index');
                    $(`#RowInterView${rowIndex}`).remove();
                });
            });

            $(document).ready(function() {
                $('[name="police_check"]:checked').trigger('change');
                $('[name="hospital_check"]:checked').trigger('change');
                $('[name="other_check"]:checked').trigger('change');
            });


            $('[name="police_check"]').change(function() {
                var vals = $(this).val();
                if (vals === 'Y') {
                    $('.policedivs').removeClass('d-none');
                } else {
                    $('.policedivs').addClass('d-none');
                }
            });
            $('[name="hospital_check"]').change(function() {
                var vals = $(this).val();
                if (vals === 'Y') {
                    $('.hospitaldivs').removeClass('d-none');
                } else {
                    $('.hospitaldivs').addClass('d-none');
                }
            });
            $('[name="other_check"]').change(function() {
                var vals = $(this).val();
                if (vals === 'Y') {
                    $('.otherdivs').removeClass('d-none');
                } else {
                    $('.otherdivs').addClass('d-none');
                }
            });

            $(function() {
                $('#incident_report_edit').validate({
                    rules: {
                        eventDate: {
                            required: true
                        },
                        eventTime: {
                            required: true
                        },
                        cont_unit: {
                            required: true
                        },
                        cont_location: {
                            required: true
                        },
                        cont_dept: {
                            required: true
                        },
                        'eventType[]': {
                            required: true
                        },
                        'eventRelatedTo[]': {
                            required: true
                        },
                        description: {
                            required: true
                        },
                        'other_photo_img[]': {
                            required: true
                        },
                        'personDatas[0][perEmployeeName]': {
                            required: true
                        }
                    },
                    messages: {
                        eventDate: {
                            required: "Event Date is Required"
                        },
                        eventTime: {
                            required: "Event Time is Required"
                        },
                        cont_unit: {
                            required: "Unit is Required"
                        },
                        cont_location: {
                            required: "Location is Required"
                        },
                        cont_dept: {
                            required: "Department is Required"
                        },
                        'eventType[]': {
                            required: "Please select at least one Event Type"
                        },
                        'eventRelatedTo[]': {
                            required: "Please select at least one Event Related To option"
                        },
                        description: {
                            required: "Description is Required"
                        },
                        'other_photo_img[]': {
                            required: "Please upload at least one file"
                        },
                        'personDatas[0][perEmployeeName]': {
                            required: 'Employee is Required'
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback text-danger');

                        if (element.attr('name') === 'eventTime') {
                            error.insertAfter(element.closest('.form-group'));
                            return;
                        }

                        if (element.attr('name') === 'eventType[]') {
                            error.insertAfter(element.closest('.form-group'));
                            return;
                        }

                        if (element.attr('name') === 'eventRelatedTo[]') {
                            error.insertAfter(element.closest('.form-group'));
                            return;
                        }

                        if (element.attr('name') === 'other_photo_img[]') {
                            error.appendTo(element.closest('.btn-file'));
                            return;
                        }
                        if (element.closest('.form-input').length) {
                            element.closest('.form-input').append(error);
                        } else {
                            error.insertAfter(element);
                        }
                    },
                    highlight: function(element, errorClass, validClass) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element, errorClass, validClass) {
                        $(element).removeClass('is-invalid');
                    },
                    submitHandler: function(form) {
                        form.submit();
                    }
                });

                $('input, select, textarea').on('change blur', function() {
                    $('#incident_report_edit').validate().element(this);
                });

                $('[name="other_photo_img[]"]').on('change', function() {
                    $('#incident_report_edit').validate().element(this);
                });
            });
        </script>
    <?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\incident\reporting\edit.blade.php ENDPATH**/ ?>