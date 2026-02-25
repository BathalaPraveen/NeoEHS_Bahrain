<?php $__env->startSection('title', 'Safety Briefing By Contractor PIC'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list')); ?>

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
                            <li class="breadcrumb-item" aria-current="page">Learning Management</li>
                            <li class="breadcrumb-item" aria-current="page">Learning Form</li>
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing Contractor PIC</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-body">
                            <div class="card-header">

                                <div class="d-lg-flex align-items-center gap-3">

                                    <div class="position-relative">
                                        <h5 class="card-title">Safety Briefing Contractor PIC</h5>
                                    </div>
                                    <div class="ms-auto">


                                        <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['href' => ''.e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/add')).'','dataId' => '','class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-add'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonAdd::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2381953300fb070ce42418916ede54ba)): ?>
<?php $attributes = $__attributesOriginal2381953300fb070ce42418916ede54ba; ?>
<?php unset($__attributesOriginal2381953300fb070ce42418916ede54ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2381953300fb070ce42418916ede54ba)): ?>
<?php $component = $__componentOriginal2381953300fb070ce42418916ede54ba; ?>
<?php unset($__componentOriginal2381953300fb070ce42418916ede54ba); ?>
<?php endif; ?>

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
                            <hr />

                            <div id="search" class="collapse">
                                <form action="" id="formsearch">
                                    <div class="card-body">
                                        <div class="col-md-12">
                                            <div class="row location-group-data">

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="safety_brief_auto_id" class="form-label">Safety Briefing
                                                        Id</label>
                                                    <select name="safety_brief_auto_id" id="safety_brief_auto_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Safety Briefing Id</option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $safetyBriefAudtoId; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sbid): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e(encryptId($sbid->safety_briefing_auto_id)); ?>">
                                                                <?php echo e($sbid->safety_briefing_auto_id); ?>

                                                            </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="contractor_company_name" class="form-label ">Company
                                                        Name</label>
                                                    <select name="contractor_company_name" id="contractor_company_name"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Company Name</option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getContractorCompany; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $companyName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e($companyName->company_name); ?>">
                                                                <?php echo e($companyName->company_name); ?>

                                                            </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>

                                                <input type="hidden" name="status" value="<?php echo e($status); ?>">

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="title_project_job_award" class="form-label">Title/Project of
                                                        Job Awarded</label>
                                                    <select name="title_project_job_award" id="title_project_job_award"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Title/Project of Job Awarded</option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getTitleProjectAward; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tpa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e($tpa->title_project_job_awarded); ?>">
                                                                <?php echo e($tpa->title_project_job_awarded); ?>

                                                            </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>

                                                

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="bu" class="form-label ">Business
                                                        Unit</label>
                                                    <select name="bu" class="form-control bu select2" id="bu">
                                                        <option value="" selected>Select Business Unit</option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $business_unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e($bu->id); ?>">
                                                                <?php echo e($bu->businees_unit_name); ?>

                                                            </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input non_rapid_rail d-none">
                                                    <label for="location_id" class="form-label ">Location</label>
                                                    <select name="location_id" class="form-control location_id select2"
                                                        id="location_id">
                                                        <option value="" selected>Select Location</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input rapid_rail d-none">
                                                    <label for="line_id" class="form-label ">Line</label>
                                                    <select name="line_id" class="form-control line_id select2"
                                                        id="line_id">
                                                        <option value="" selected>Select Line</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input rapid_rail d-none">
                                                    <label for="type_id" class="form-label ">Type</label>
                                                    <select name="type_id" class="form-control type_id select2"
                                                        id="type_id">
                                                        <option value="" selected>Select Type</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input rapid_rail d-none">
                                                    <label for="sub_location_id" class="form-label ">Sub Location</label>
                                                    <select name="sub_location_id"
                                                        class="form-control sub_location_id select2" id="sub_location_id">
                                                        <option value="" selected>Select Sub Location</option>
                                                    </select>
                                                </div>


                                                

                                                <input type="hidden" name="bu_status"
                                                    value="<?php echo e($bu_id ? encryptId($bu_id) : ''); ?>">
                                                <input type="hidden" name="month" value="<?php echo e($month); ?>">
                                                <input type="hidden" name="chart_type" value="<?php echo e($chart_type); ?>">
                                                <input type="hidden" name="location_id" value="<?php echo e($location_id); ?>">
                                                <input type="hidden" name="card_status" value="<?php echo e($card_status); ?>">
                                                <input type="hidden" name="bussiness_unit" value="<?php echo e($bu_status); ?>">
                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="datepickersearch" class="form-label">From Date (Created
                                                        Date)</label>
                                                    <div class="input-group">

                                                        <input type="text" class="form-control date-reset"
                                                            id="datepickersearch" name="datepickersearch">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-alt"></i>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="enddatepickersearch" class="form-label">To Date (Created
                                                        Date)</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control  date-reset"
                                                            id="enddatepickersearch" name="enddatepickersearch">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-alt"></i>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                                    <?php if (isset($component)) { $__componentOriginal1b2f996b78493ff47c09ad9b5b813180 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b2f996b78493ff47c09ad9b5b813180 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSearch::resolve(['class' => 'me-2'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSearch::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b2f996b78493ff47c09ad9b5b813180)): ?>
<?php $attributes = $__attributesOriginal1b2f996b78493ff47c09ad9b5b813180; ?>
<?php unset($__attributesOriginal1b2f996b78493ff47c09ad9b5b813180); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b2f996b78493ff47c09ad9b5b813180)): ?>
<?php $component = $__componentOriginal1b2f996b78493ff47c09ad9b5b813180; ?>
<?php unset($__componentOriginal1b2f996b78493ff47c09ad9b5b813180); ?>
<?php endif; ?>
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
                                                <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                                    <label>
                                                        <input type="checkbox" id="saveStateCheckbox"
                                                            name="saveStateCheckbox" class="checkbox-reset"> Enable State
                                                        Save
                                                    </label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </form>
                                <hr>
                            </div>

                            <div class="table-responsive">
                                <table id="datatable-list"
                                    class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th><?php echo e(__('common.sno')); ?></th>
                                            <th><?php echo e(__('learning_management.safety_briefing_id')); ?></th>
                                            <th><?php echo e(__('learning_management.company_name')); ?></th>
                                            <th><?php echo e(__('learning_management.title_project_job_awarded')); ?></th>
                                            <th><?php echo e(__('common.date')); ?></th>
                                            <th><?php echo e(__('common.status')); ?></th>
                                            <th><?php echo e(__('common.action')); ?></th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script type="text/javascript">
        $(document).on("change", "#bu", function() {
            bu_change();
        });


        function bu_change() {
            let bu_id = $("#bu").val();
            $(".location-group-data").each(function() {
                let parentDiv = $(this);

                if (bu_id == 1) {
                    parentDiv.find('.rapid_rail').removeClass('d-none');
                    parentDiv.find('.non_rapid_rail').addClass('d-none');
                } else {
                    parentDiv.find('.non_rapid_rail').removeClass('d-none');
                    parentDiv.find('.rapid_rail').addClass('d-none');
                }

                let departmentDropdown = parentDiv.find(".department_id");

                let locationDropdown = parentDiv.find(".location_id");
                let lineDropdown = parentDiv.find(".line_id");
                let typeDropdown = parentDiv.find(".type_id");
                let sublocationDropdown = parentDiv.find(".sub_location_id");

                let selectedDepartment = departmentDropdown.val();

                let selectedLocation = locationDropdown.val();
                let selectedLine = lineDropdown.val();
                let selectedType = typeDropdown.val();
                let selectedSubLocation = sublocationDropdown.val();

                locationDropdown.empty().append('<option value="" selected>Select Location</option>');
                lineDropdown.empty().append('<option value="" selected>Select Line</option>');
                typeDropdown.empty().append('<option value="" selected>Select Type</option>');
                sublocationDropdown.empty().append('<option value="" selected>Select Sub Location</option>');

                $.ajax({
                    url: '<?php echo e(admin_url('audit-management/audit-plan/get_location')); ?>',
                    type: "GET",
                    data: {
                        bu_id: bu_id
                    },
                    success: function(response) {
                        if (response.locations && response.locations.length > 0) {
                            $.each(response.locations, function(index, location) {
                                locationDropdown.append(
                                    `<option value="${location.id}">${location.location_name}</option>`
                                );
                            });
                            locationDropdown.val(selectedLocation).trigger(
                                "change");
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });

                departmentDropdown.on("change", function() {
                    let dept_id = $(this).val();
                    auditeeDropdown.html('<option value="" selected>Select Auditee</option>');
                    $.ajax({
                        url: '<?php echo e(admin_url('audit-management/audit-plan/get_auditee')); ?>',
                        type: "GET",
                        data: {
                            dept_id: dept_id
                        },
                        success: function(response) {
                            if (response.auditee_id && response.auditee_id.length >
                                0) {
                                let options =
                                    '<option value="" selected>Select Auditee</option>';
                                $.each(response.auditee_id, function(index,
                                    auditee) {
                                    options +=
                                        `<option value="${auditee.id}">${auditee.name}</option>`;
                                });
                                auditeeDropdown.html(options);
                                auditeeDropdown.val(selectedAuditee).trigger(
                                    "change");
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                });
                departmentDropdown.val(selectedDepartment).trigger("change");


                $.ajax({
                    url: '<?php echo e(admin_url('audit-management/audit-plan/get_line')); ?>',
                    type: "GET",
                    data: {
                        bu_id: bu_id
                    },
                    success: function(response) {
                        if (response.lines && response.lines.length > 0) {
                            $.each(response.lines, function(index, line) {
                                lineDropdown.append(
                                    `<option value="${line.id}">${line.line_name}</option>`
                                );
                            });
                            lineDropdown.val(selectedLine).trigger(
                                "change");
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });

                lineDropdown.on("change", function() {
                    let line_id = $(this).val();
                    typeDropdown.html(
                        '<option value="" selected>Select Type</option>');

                    $.ajax({
                        url: '<?php echo e(admin_url('audit-management/audit-plan/get_type')); ?>',
                        type: "GET",
                        data: {
                            bu_id: bu_id,
                            line_id: line_id
                        },
                        success: function(response) {
                            if (response.types && response.types.length > 0) {
                                let options =
                                    '<option value="" selected>Select Type</option>';

                                $.each(response.types, function(index, type) {
                                    options +=
                                        `<option value="${type.id}">${type.type_name}</option>`;
                                });

                                typeDropdown.html(
                                    options);
                                typeDropdown.val(selectedType).trigger(
                                    "change");
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                });

                typeDropdown.on("change", function() {
                    let type_id = $(this).val();
                    let line_id = lineDropdown.val();

                    sublocationDropdown.html('<option value="" selected>Select Sub Location</option>');

                    $.ajax({
                        url: '<?php echo e(admin_url('audit-management/audit-plan/get_sub_location')); ?>',
                        type: "GET",
                        data: {
                            bu_id: bu_id,
                            line_id: line_id,
                            type_id: type_id,
                        },
                        success: function(response) {
                            if (response.sub_locations && response.sub_locations.length > 0) {
                                let options =
                                    '<option value="" selected>Select Sub Location</option>';

                                $.each(response.sub_locations, function(index, sublocation) {
                                    options +=
                                        `<option value="${sublocation.id}">${sublocation.sub_location_name}</option>`;
                                });

                                sublocationDropdown.html(options);
                                sublocationDropdown.val(selectedSubLocation).trigger("change");
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                });
            });
        }


        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
        });

        function initializeDataTable(stateSave) {
            var tableID = '#datatable-list';
            if ($.fn.DataTable.isDataTable(tableID)) {
                $(tableID).DataTable().destroy();
            }

            var table = $(tableID).DataTable({
                autoWidth: false,
                responsive: true,
                processing: false,
                serverSide: true,
                searching: false,
                ordering: true,
                stateSave: true,
                stateSaveCallback: function(settings, data) {
                    if ($('#saveStateCheckbox').is(':checked')) {
                        $('input, select').each(function() {
                            let fieldName = $(this).attr('id');
                            if (fieldName) {
                                if ($(this).is(':checkbox')) {
                                    data[fieldName] = $(this).is(':checked');
                                } else {
                                    data[fieldName] = $(this).val();
                                }
                            }
                        });
                        data.saveStateCheckbox = true;
                        localStorage.setItem('DataTables_', JSON.stringify(data));
                    } else {
                        localStorage.removeItem('DataTables_');
                    }
                },

                stateLoadCallback: function(settings) {
                    let state = JSON.parse(localStorage.getItem('DataTables_'));
                    if (state && state.saveStateCheckbox) {
                        $.each(state, function(key, value) {
                            let element = $('#' + key);
                            if (element.length) {
                                if (element.is(':checkbox')) {
                                    element.prop('checked', value);
                                } else if (element.is('select')) {
                                    element.val(value).trigger('change');
                                } else {
                                    element.val(value);
                                }
                            }
                        });
                        return state;
                    }
                    return null;
                },
                dom: 'Bfrtip',
                ajax: {
                    url: "<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list')); ?>",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        let formData = $('#formsearch').serialize();
                        let params = new URLSearchParams(formData);
                        params.forEach((value, key) => d[key] = value);
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'safety_briefing_auto_id',
                        name: 'safety_briefing_auto_id'
                    },
                    {
                        data: 'company_name',
                        name: 'company_name'
                    },
                    {
                        data: 'title_project_job_awarded',
                        name: 'title_project_job_awarded'
                    },
                    {
                        data: 'start_date',
                        name: 'start_date'
                    },
                    {
                        data: 'contractor_pic_form_status',
                        name: 'contractor_pic_form_status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false
                    }
                ],
                aLengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                buttons: [{
                        extend: 'collection',
                        className: 'mb-3',
                        text: '<?php echo e(__('common.export')); ?>',
                        buttons: [{
                                extend: 'pdf',
                                text: '<?php echo e(__('common.pdf')); ?>',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    var formData = $('#formsearch').serialize();
                                    var exportUrl =
                                        "<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/export/pdf')); ?>";
                                    window.location.href = exportUrl + '?search=' + searchValue + '&' +
                                        formData;
                                }
                            },
                            {
                                extend: 'excel',
                                text: '<?php echo e(__('common.excel')); ?>',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    var formData = $('#formsearch').serialize();
                                    var exportUrl =
                                        "<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/export/excel')); ?>";
                                    window.location.href = exportUrl + '?search=' + searchValue + '&' +
                                        formData;
                                }
                            }
                        ]
                    },
                    {
                        className: 'mb-3',
                        "extend": 'pageLength',
                        "text": '<?php echo e(__('common.show')); ?> 10 <?php echo e(__('common.records')); ?>'
                    }
                ]
            });

            table.on('length.dt', function(e, settings, len) {
                var text = '<?php echo e(__('common.show')); ?> ' + len + ' <?php echo e(__('common.records')); ?>';
                $('.buttons-page-length').find('span').text(text);
            });

            $(document).on('click', '#searchform', function() {
                table.draw();
            });

            $(document).on('click', '#resetform', function() {
                $('#formsearch .select2').val('').trigger('change');
                $('#formsearch .input-box').val('').trigger('change');
                $('#formsearch .date-reset').val('').trigger('change');
                $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });

            /* Status Change */
            $(document).on('click', '.statusChange', function() {
                var id = $(this).data('id');
                var types = $(this).data('type');
                if (types == 1) {
                    var title = '<?php echo e('Do You want to In-Activate Safety Briefing Material Details'); ?>';
                    var text = '<?php echo e(__('common.inactive')); ?>';
                    var btncolor = '#dc3545'

                } else {
                    var title = '<?php echo e('Do You want to Activate Safety Briefing Material Details'); ?>';
                    var text = '<?php echo e(__('common.active')); ?>';
                    var btncolor = '#7ddc35'
                }

                Swal.fire({
                    title: title,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: text,
                    confirmButtonColor: btncolor,
                    customClass: {
                        confirmButton: 'btn-skew',
                        cancelButton: 'btn-skew'
                    },
                }).then((result) => {


                    if (result.value) {
                        $.ajax({
                            url: "<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/status')); ?>",
                            type: 'post',

                            data: {
                                _token: "<?php echo e(csrf_token()); ?>",
                                id: id,
                                types: types
                            },
                            success: function(response) {
                                const Toast = Swal.mixin({
                                    toast: true,
                                    position: 'top-right',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true,
                                    didOpen: (toast) => {
                                        toast.addEventListener(
                                            'mouseenter',
                                            Swal.stopTimer)
                                        toast.addEventListener(
                                            'mouseleave',
                                            Swal.resumeTimer
                                        )
                                    }
                                });
                                Toast.fire({
                                    icon: 'success',
                                    title: response.msg
                                });
                                table.draw();
                            },
                            error: function(data) {
                                $.notify(data.responseJSON.msg, "error");
                            }
                        });
                    } else if (result.isDenied) {
                        Swal.fire('Something went wrong', '', 'info');
                    }
                })

            });
        }

        $(document).ready(function() {
            var savedState = localStorage.getItem('saveStateCheckbox') === 'true';
            $('#saveStateCheckbox').prop('checked', savedState);
            initializeDataTable(savedState);
            $('#saveStateCheckbox').on('change', function() {
                var isChecked = $(this).is(':checked');
                localStorage.setItem('saveStateCheckbox', isChecked);
                if (!isChecked) {
                    localStorage.removeItem('DataTables_');
                }
                initializeDataTable(isChecked);
            });
        });



        /* Delete Record */

        $(document).on('click', '.recordDelete', function() {

            var id = $(this).data('id');
            var login_id = $(this).data('login_id');

            var title = '<?php echo e('Do You want to Delete Checklist Subtype Details'); ?>';
            var text = '<?php echo e(__('common.delete')); ?>';
            var btncolor = '#dc3545';

            Swal.fire({
                title: title,
                icon: 'warning',
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: text,
                confirmButtonColor: btncolor,
                denyButtonColor: '#28a745',
                customClass: {
                    confirmButton: 'btn-skew',
                    cancelButton: 'btn-skew'
                },
            }).then((result) => {

                if (result.value) {
                    $.ajax({
                        url: "<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/delete')); ?>",
                        type: 'post',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id,
                            login_id: login_id
                        },
                        success: function(response) {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal
                                        .stopTimer);
                                    toast.addEventListener('mouseleave', Swal
                                        .resumeTimer);
                                }
                            });

                            Toast.fire({
                                icon: 'success',
                                title: response.msg
                            });

                            var table = $('#datatable-list')
                                .DataTable();
                            table.draw();
                        },
                        error: function(data) {
                            if (data.status === 406 && data.responseJSON.msg ===
                                'module_exits') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Checklist Sub Type Deletion Failed: Module Dependencies Exist.',
                                });
                            } else {
                                $.notify(data.responseJSON.msg, "error");
                            }
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire('Something went wrong', '', 'info');
                }
            });

        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\safety_briefing_contractor_pic\list.blade.php ENDPATH**/ ?>