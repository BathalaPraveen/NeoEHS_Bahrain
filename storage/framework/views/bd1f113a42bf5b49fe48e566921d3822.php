<?php $__env->startSection('title', 'Monthly Inspection'); ?>
<?php $__env->startSection('pageurl', admin_url('inspection_category/list')); ?>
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

        /* Force jasny preview to stay inside card */
        .fileinput-preview {
            width: 100% !important;
            height: 150px !important;
            overflow: hidden !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        .fileinput-preview img {
            max-width: 100% !important;
            max-height: 100% !important;
            object-fit: cover !important;
        }

        /* Custom close button */
       .btn-close-custom {
        border: 1px solid #ced4da;
        background: #fff;
        color: #333;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        font-size: 18px;
        line-height: 28px;
        text-align: center;
        cursor: pointer;
        margin-left: 10px; /* gap from title */
    }

    .btn-close-custom:hover {
        background: #dc3545;
        color: #fff;
        border-color: #dc3545;
    }

        .modal-body {
    position: relative;
}

        /* ===== Evidence Upload Popup Design ===== */

       .evidence-card {
            display: flex;
            flex-direction: column;
            width: 100%;
            padding-top: 15px; /* adjust as needed */
        }


        .evidence-card:hover {
            border-color: #0d6efd;
        }

        .evidence-preview {
            height: 150px;
            border-radius: 6px;
            background: #f1f3f5;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .evidence-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .empty-preview {
            text-align: center;
            color: #9e9e9e;
        }

        .empty-preview i {
            font-size: 40px;
            margin-bottom: 5px;
        }

        .evidence-footer {
            margin-top: auto;
        }

        .image-upload {
            display: flex;
        }

        .evidence-footer .btn-file {
            font-size: 12px;
        }

        .delete-btn {
            background: none;
            border: none;
            color: #dc3545;
            font-size: 16px;
            cursor: pointer;
        }

        /* Modal title visibility */
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #2C4F82;
            padding: 12px 16px;
        }

       .modal-title {
            color: #fff !important;
            font-weight: 600;
            margin: 0; /* VERY IMPORTANT */
        }

        /* Add More button style */
        .add-more {
            position: absolute;
            right: 15px;
            top: 12px;
            font-weight: 500;
        }

        .add-more i {
            margin-right: 4px;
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
                            <li class="breadcrumb-item">Inspection Management</li>
                            <li class="breadcrumb-item active">Monthly Inspection List</li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Monthly Inspection</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">Edit Monthly Inspection</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('monthly_inspection/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="inspectionedit" novalidate method="POST"
                                    action="<?php echo e(admin_url('monthly_inspection/edit/submit')); ?>" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Inspection Observer Details</h5>
                                        </div>
                                        <input type="hidden" name="id" id="id"
                                            value="<?php echo e(encryptId($inspectionData->ins_auto_id)); ?>">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Inspection Observer</label>
                                                <input type="text" readonly name="ins_reporter" id='ins_reporter'
                                                    class="form-control"
                                                    value="<?php echo e(getUsername($inspectionData->ins_reporter_id)); ?>">
                                            </div>
                                            <input type="hidden" name="ins_reporter_id" id="ins_reporter_id"
                                                value="<?php echo e($inspectionData->ins_reporter_id); ?>">

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control"
                                                    value="<?php echo e(getDesignationname($inspectionData->user_desgination_id)); ?>">
                                            </div>
                                            <input type="hidden" name="ins_reporter_desg_id" id="ins_reporter_desg_id"
                                                value="<?php echo e($inspectionData->ins_reporter_desg_id); ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Reported Date and Time</label>
                                                <input type="text" readonly name="ins_report_datetime" id='ins_reporter'
                                                    class="form-control"
                                                    value="<?php echo e(Displaydatetimeformat($inspectionData->ins_report_datetime)); ?>">
                                            </div>
                                            <input type="hidden" name="insp_report_datetime" id="insp_report_datetime"
                                                value="<?php echo e($currentDateTime); ?>">
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Operating Management Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="hidden" name="cont_company" id="cont_company"
                                                value="<?php echo e(encryptId($inspectionData->ins_comp_id)); ?>">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                <select name="cont_company" id="cont_company" class=" form-control select2"
                                                    disabled style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_comp')); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($list->id)); ?>"
                                                            <?php if($inspectionData->ins_comp_id == $list->id): ?> selected <?php endif; ?>>
                                                            <?php echo e($list->company_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger cont_company_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                <select name="cont_location" id="cont_location"
                                                    class=" form-control select2"disabled style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_loc')); ?>

                                                    </option>
                                                </select>
                                                <span class="text-danger cont_location_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <input type="hidden" name="cont_location" id="cont_location"
                                            value="<?php echo e(encryptId($inspectionData->ins_area_id)); ?>">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    disabled style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_unit')); ?>

                                                    </option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                            <input type="hidden" name="cont_unit" id="cont_unit"
                                                value="<?php echo e(encryptId($inspectionData->ins_building_id)); ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_dept')); ?>

                                                    </option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Project </label>
                                                <select name="ins_project_id" id="ins_project_id" disabled
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">Select Project</option>
                                                    <option value="NEOEHS"
                                                        <?php echo e($inspectionData->ins_project_id == '1' ? 'selected' : ''); ?>>
                                                        1100MWac AHK Solar PV Independent Power Plant
                                                    </option>
                                                </select>
                                            </div>
                                            <input type="hidden" name="ins_project_id" id="ins_project_id"
                                                value="<?php echo e($inspectionData->ins_project_id); ?>">
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Inspection Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Category</label>
                                                <select name="ins_cat_id" id="ins_cat_id" class=" form-control select2"
                                                    style="width: 100%" disabled>
                                                    <option value="">Select Category</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $inspection_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e($cat->id); ?>"
                                                            <?php if($inspectionData->ins_cat_id == $cat->id): ?> selected <?php endif; ?>>
                                                            <?php echo e($cat->category); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>

                                                <input type="hidden" name="ins_epc_id"
                                                    value="<?php echo e($inspectionData->ins_cat_id); ?>">
                                                <input type="hidden" name="ins_cat_id" id="ins_cat_id"
                                                    value="<?php echo e($inspectionData->ins_cat_id); ?>">
                                                <span class="text-danger cont_company_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Date of Inspection</label>
                                                <input type="text" name="ins_date" id="ins_date"
                                                    class="form-control"
                                                    value="<?php echo e(Displaydateformat($inspectionData->ins_date)); ?>">
                                                <span class="text-danger other_cert_start_date_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>

                                        <div class="mb-4"></div>
                                        <div id="modalContainer"></div>
                                        <div class="row m-t-10" id="subcategory_div" style="display: none">
                                            <table class="table table-bordered">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Sl. No.</th>
                                                        <th>Items to be checked</th>
                                                        <th><i class="fa fa-check text-success" aria-hidden="true"></i>
                                                        </th>
                                                        <th><i class="fa fa-times text-danger" aria-hidden="true"></i>
                                                        </th>
                                                        <th>Evidence</th>
                                                        <th>Notes / Comments</th>
                                                        <th>Send to Atar</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="subcategory_table">

                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mt-2 mb-3 text-center">
                                                <hr>
                                                <input type="hidden" name="action_type" id="action_type"
                                                    value="1">
                                                <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attr_sub' => '1']); ?>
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
                                                <button type="button" id="drafted" attr_drft="0"
                                                    class="btn btn-info"><?php echo e(__('common.draft')); ?></button>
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
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });

        function toggleFields() {
            var obsType = $('#ins_type_id option:selected').data('id');
            var obsRiskId = $('#ins_risk_id').val();
            console.log("Observation Type:", obsType);
            console.log("Risk Rating:", obsRiskId);
            console.log("Current Risk Rating Display:", $('.risk_rating').css('display'));
            if (obsType == 1 || obsType == 2) {
                $('.risk_rating')
                    .removeClass('force-hide')
                    .removeAttr('style')
                    .css({
                        'display': 'block',
                        'visibility': 'visible',
                        'opacity': '1'
                    });
            } else {
                $('.risk_rating')
                    .addClass('force-hide')
                    .removeAttr('style')
                    .css({
                        'display': 'none',
                        'visibility': 'hidden',
                        'opacity': '0',
                        'height': '0px'
                    });

                $('#ins_risk_id').val('').trigger('change');
            }
        }
        $(document).ready(function() {
            toggleFields();
            $('#ins_type_id, #ins_risk_id').on('change', function() {
                toggleFields();
            });
        });
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "<?php echo e(encryptId($inspectionData->ins_area_id) ?? '0'); ?>";
            var preselectedUnitId = "<?php echo e(encryptId($inspectionData->ins_building_id) ?? '0'); ?>";
            var preselectedDepartmentId = "<?php echo e(encryptId($inspectionData->ins_dept_id) ?? '0'); ?>";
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
                            console.log("Fetched Locations:", data);
                            console.log("Preselected Location ID:", preselectedLocationId);

                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                console.log("Comparing:", value.id, "with",
                                    preselectedLocationId);
                                var selected = (String(value.id).trim() === String(
                                    preselectedLocationId).trim()) ? 'selected' : '';
                                console.log("Result:", selected);
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            $('#cont_location').val(preselectedLocationId).trigger('change');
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

        $(document).ready(function() {
            toggleFields();
            $('#ins_type_id').on('change', function() {
                toggleFields();
            });
        });
        $(document).ready(function() {
            let today = new Date();
            let pastTwoDays = new Date();
            pastTwoDays.setDate(today.getDate() - 2);

            $("#ins_date").datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true,
                startDate: pastTwoDays,
                endDate: today
            });
            let obsDate = "<?php echo e(Displaydateformat($inspectionData->ins_date)); ?>";
            if (obsDate) {
                $("#ins_date").val(obsDate);
            }
            $("#ins_date").on('focus', function() {
                $(this).val('');
            });
        });
        $.validator.setDefaults({
            ignore: []
        });
        $(document).ready(function() {


            function validateFieldGroup(selector, errorMessage) {
                let isValid = true;
                $(selector).each(function() {
                    let field = $(this);
                    let errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                    errorSpan.text('');
                    field.removeClass('invalid-input');

                    if (!field.val()) {
                        errorSpan.text(errorMessage);
                        field.addClass('invalid-input');
                        isValid = false;
                    }
                });
                return isValid;
            }

            function validateImage(fileInput) {
                let file = fileInput.files[0];
                let errorSpan = $(fileInput).closest('.form-group').find('.useeafterfix_error');
                errorSpan.text('');

                if (file) {
                    let fileType = file.type;
                    let allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];

                    if (!allowedTypes.includes(fileType)) {
                        $(fileInput).val(""); // Clear invalid input
                        errorSpan.text("Only images (JPG, PNG, GIF, WEBP) are allowed.");
                        return false;
                    }
                }
                return true;
            }

            function initializeValidation(isDraft) {
                $('#inspectionedit').validate({
                    ignore: [],
                    rules: {
                        cont_company: {
                            required: true
                        },
                        cont_location: {
                            required: true
                        },
                        cont_unit: {
                            required: true
                        },
                        cont_dept: {
                            required: true
                        },
                        ins_project_id: {
                            required: !isDraft
                        },
                        ins_cat_id: {
                            required: !isDraft
                        },
                        ins_date: {
                            required: !isDraft
                        },

                    },
                    messages: {
                        cont_company: {
                            required: "Select Company"
                        },
                        cont_location: {
                            required: "Select Location"
                        },
                        cont_unit: {
                            required: "Select Unit"
                        },
                        cont_dept: {
                            required: "Select Department"
                        },
                        ins_project_id: {
                            required: "Select Project"
                        },
                        ins_cat_id: {
                            required: "Select Category"
                        },
                        ins_date: {
                            required: "Date of Inspection is Required"
                        },
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.form-input').append(error);
                    },
                    highlight: function(element) {
                        if (element.id !== "ins_date") {
                            $(element).addClass('is-invalid');
                        }
                    },
                    unhighlight: function(element) {
                        if (element.id !== "ins_date") {
                            $(element).removeClass('is-invalid');
                        }
                    },
                    submitHandler: function(form) {
                        form.submit();
                    },
                });
            }
            initializeValidation(false);
            $("#drafted").on("click", function() {
                $("#action_type").val(0);
                initializeValidation(true);
                $("#inspectionedit").submit();
            });
            $(".submit-buttons").on("click", function(e) {
                e.preventDefault();
                $("#action_type").val(1); // Submit mode
                initializeValidation(false); // Full validation

                // Validate table rows
                let isValid = true;
                let firstErrorRow = null;

                $('#subcategory_table tr').each(function() {
                    const $row = $(this);
                    const dropdown = $row.find('select[name^="item[outcome]"]');
                    const notesInput = $row.find('textarea[name^="item[notes]"]');
                    const isChecked = $row.find('input[name^="item[is_checked]"]').prop('checked');
                    const errorMessage = notesInput.siblings('.error-message');
                    const outcomeValue = dropdown.val();

                    errorMessage.hide();

                    if ((isChecked && notesInput.val().trim() === '') ||
                        (!isChecked && (outcomeValue === '2' || outcomeValue === '1') && notesInput
                            .val().trim() === '')) {
                        isValid = false;
                        errorMessage.show();

                        // Track first error row for scrolling
                        if (!firstErrorRow) {
                            firstErrorRow = $row;
                        }
                    }
                });

                // Scroll to first error if any
                if (!isValid && firstErrorRow) {
                    $('html, body').animate({
                        scrollTop: firstErrorRow.offset().top - 100
                    }, 500);

                    Swal.fire({
                        title: 'Validation Error',
                        text: 'Please complete all required fields',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
                // If validation passes, submit the form
                else if ($("#inspectionedit").valid()) {
                    $("#inspectionedit").submit();
                }
            });








            var categoryId = $('#ins_cat_id').val();
            var isEditForm = categoryId !== "";

            $('#ins_cat_id').change(function() {
                categoryId = $(this).val();
                fetchCategoryDetails(categoryId);
            });

            if (isEditForm) {
                fetchCategoryDetails(categoryId);
            }

            function generateDropdown(slNo, editStatus) {
                const dropmonthlystatus = <?php echo json_encode($dropmonthlystatus, 15, 512) ?>;

                let dropdown =
                    `<select id="dropdown_${slNo}" name="item[outcome][${slNo}]" class="form-control select2 monthly_status">`;

                for (const [value, label] of Object.entries(dropmonthlystatus)) {
                    const selected = value == editStatus ? 'selected' : '';
                    dropdown += `<option value="${value}" ${selected}>${label}</option>`;
                }

                dropdown += '</select>';
                return dropdown;
            }

            function fetchCategoryDetails(categoryId) {

                var insId = $('#id').val();


                $('#subcategory_div').hide();
                $('#image_div').hide();
                $('#subcategory_table').empty();
                $('#modalContainer').empty();

                let itemData = <?php echo json_encode($getItemdatas, 15, 512) ?>;


                let isatar = <?php echo json_encode($isatar, 15, 512) ?>;

                let item_id = '';
                let subcatdata_id = '';

                if (isatar && itemData.length > 0) {
                    item_id = itemData[0].insp_item_auto_id;

                    console.log(item_id);
                    subcatdata_id = itemData[0].fk_item_subcatdata_id;
                    console.log(subcatdata_id);
                }

                $.ajax({
                    url: "<?php echo e(admin_url('monthly_inspection/fetch_category_data')); ?>",
                    type: "POST",
                    data: {
                        category_id: categoryId,
                        ins_id: insId,
                        item_id: item_id,
                        subcatdata_id: subcatdata_id,
                        '_token': "<?php echo e(csrf_token()); ?>"
                    },
                    dataType: "json",
                    success: function(response) {
                        var subcategoryTable = $('#subcategory_table');
                        var modalContainer = $('#modalContainer');
                        subcategoryTable.empty();
                        var slNo = 1;
                        $('#subcategory_div').show();
                        console.log(response);

                        if (response.subcategoriesdata) {
                            var evidence = response.evidence_images;
                            console.log(JSON.stringify(response));
                            $.each(response.subcategoriesdata, function(subcatId, subcategory) {
                                if (!subcategory.data || subcategory.data.length === 0) {
                                    return;
                                }

                                subcategoryTable.append(
                                    '<tr style="background-color: #E3F2FD; font-size: 17px;">' +
                                    '<td colspan="7"><strong>' + subcategory.subcategory +
                                    '</strong></td>' +
                                    '</tr>'
                                );

                                $.each(subcategory.data, function(key, data) {
                                    let checkedYes = '';
                                    let checkedNo = '';
                                    let itemActionReq = '';
                                    let ins_item_id = '';
                                    let is_checked = '';
                                    let unique_id = '';

                                    $.each(itemData, function(index, item) {
                                        if (item.fk_item_subcatdata_id == data
                                            .id) {
                                            if (item.insp_item_condition ==
                                                '0') {
                                                checkedYes = 'checked';
                                            } else if (item
                                                .insp_item_condition == '1') {
                                                checkedNo = 'checked';
                                            }
                                            itemActionReq = item.insp_desc ||
                                                '';
                                            ins_item_id = item
                                                .insp_item_auto_id || '';
                                            unique_id = item.insp_atar_uni_id ||
                                                '';
                                            is_checked = (parseInt(item
                                                    .send_to_atar) === 1) ?
                                                'checked' : '';
                                        }
                                    });

                                    subcategoryTable.append(
                                        '<tr>' +
                                        '<input type="hidden" name="item[ins_item_id][' +
                                        slNo + ']" value="' + ins_item_id + '"> ' +
                                        '<input type="hidden" name="item[ins_item_uni_id][' +
                                        slNo + ']" value="' + unique_id + '"> ' +
                                        '<input type="hidden" name="item[ins_sub_id][' +
                                        slNo + ']" value="' + data
                                        .fk_subcategory_id + '"> ' +
                                        '<td>' + slNo + '</td>' +
                                        '<td>' + data.subcategorydata + '</td>' +
                                        '<input type="hidden" name="item[sub_cat_data_id][' +
                                        slNo + ']" value="' + data.id + '">' +
                                        '<td><input type="radio" name="item[selection][' +
                                        slNo + ']" value="0" ' + checkedYes +
                                        ' checked /></td>' +
                                        '<td><input type="radio" name="item[selection][' +
                                        slNo + ']" value="1" ' + checkedNo +
                                        ' /></td>' +
                                        '<td class="text-center">' +
                                        '<a href="javascript:void(0)" class="upload-trigger" data-target="#uploadModal_' +
                                        data.id + '">' +
                                        '<i class="fas fa-upload" style="cursor: pointer; font-size: 16px; color:green;" title="Upload"></i>' +
                                        '</a>' +
                                        '</td>' +
                                        '<td><textarea class="form-control notes-field" name="item[notes][' +
                                        slNo + ']" placeholder="Enter comments">' +
                                        itemActionReq + '</textarea>' +
                                        '<div class="error-message" style="color: red; display: none;"> Notes / Comments Required.</div>' +
                                        '<td class="text-center"><input style="margin-top: 15% !important;" type="checkbox" class="custom-checkbox sendAtar" name="item[is_checked][' +
                                        slNo + ']" value="1" ' + is_checked + '>' +
                                        '</td>' +
                                        '</tr>'
                                    );

                                    let modalContent = `
<div class="modal fade" id="uploadModal_${data.id}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- HEADER -->
           <div class="modal-header">
                <h5 class="modal-title">Upload Evidence</h5>
                <button type="button" class="btn-close-custom" data-dismiss="modal" aria-label="Close">
    ✕
</button>

            </div>

            <!-- BODY -->
            <div class="modal-body">

                <input type="hidden" name="image_subcatdata_id[]" value="${data.id}">

                <button type="button"
        data-id="${data.id}"
        class="add-more btn btn-outline-primary btn-sm"
        style="position:absolute; right:15px; top:15px;"><i class="fas fa-plus"></i> Add More
                </button>

                <div class="row img-container mt-4">
`;

                                    if (evidence[data.id] && evidence[data.id].length >
                                        0) {
                                        $.each(evidence[data.id], function(index,
                                            imageData) {

                                            modalContent += `
        <div class="col-md-4 image-upload mb-3">
            <div class="fileinput fileinput-new apprFileinput imgGroup evidence-card"
                 data-provides="fileinput">

                <div class="fileinput-preview evidence-preview"
                     data-trigger="fileinput">
                    <img src="<?php echo e(admin_url('')); ?>${imageData.image_path}">
                </div>

                <div class="evidence-footer">
                    <span class="btn btn-sm btn-outline-primary btn-file">
                        <span class="fileinput-new">Change</span>
                        <span class="fileinput-exists">Change</span>
                        <input type="file"
                               name="images[${data.id}][]"
                               class="atarfile"
                               accept="image/png, image/jpeg">
                    </span>

                    <input type="hidden"
                           name="existing_image[${data.id}][]"
                           value="${imageData.image_path}">
                    <input type="hidden"
                           name="image_id[${data.id}][]"
                           class="image_id"
                           value="${imageData.id}">

                    <button type="button" class="delete-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>

            </div>
        </div>`;
                                        });
                                    } else {
                                        modalContent += `
    <div class="col-md-4 image-upload mb-3">
        <div class="fileinput fileinput-new apprFileinput imgGroup evidence-card"
             data-provides="fileinput">

            <div class="fileinput-preview evidence-preview"
                 data-trigger="fileinput">
                <div class="empty-preview">
                    <i class="fas fa-image"></i>
                    <p>No Image</p>
                </div>
            </div>

            <div class="evidence-footer">
                <span class="btn btn-sm btn-outline-primary btn-file">
                    <span class="fileinput-new">Upload</span>
                    <span class="fileinput-exists">Change</span>
                    <input type="file"
                           name="images[${data.id}][]"
                           class="atarfile"
                           accept="image/png, image/jpeg">
                </span>

                <input type="hidden"
                       name="existing_image[${data.id}][]"
                       value="">
                <input type="hidden"
                       name="image_id[${data.id}][]"
                       class="image_id"
                       value="">

                <button type="button" class="delete-btn">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

        </div>
    </div>`;
                                    }


                                    modalContent += `
                </div>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer text-center">
              
            </div>

        </div>
    </div>
</div>`;


                                    modalContainer.append(modalContent);
                                    slNo++;
                                });
                            });

                            if (subcategoryTable.is(':empty')) {
                                subcategoryTable.append(
                                    '<tr>' +
                                    '<td colspan="7" style="text-align: center;">' +
                                    "No Data Found" +
                                    '</td>' +
                                    '</tr>'
                                );
                            }
                        } else {
                            subcategoryTable.append(
                                '<tr>' +
                                '<td colspan="7" style="text-align: center;">' +
                                "No Data Found" +
                                '</td>' +
                                '</tr>'
                            );
                        }

                        if (response.image_path) {
                            $('#image_div img').attr('src', "<?php echo e(asset('')); ?>" + response
                                .image_path);
                            $('#image_div').show();
                        } else {
                            $('#image_div img').attr('src', '');
                            $('#image_div').hide();
                        }

                        // Initialize modals after they're added to DOM
                        $('.modal').modal({
                            show: false
                        });

                        // Add click handler for upload triggers
                        $(document).off('click', '.upload-trigger').on('click', '.upload-trigger',
                            function() {
                                var target = $(this).data('target');
                                $(target).modal('show');
                            });
                    },
                    error: function() {
                        alert('Failed to fetch data. Please try again.');
                    }
                });
            }

            $(document).on('click', '.add-more', function () {
    let dataId = $(this).data('id');

    let newImageUpload = `
    <div class="col-md-4 image-upload mb-3">
        <div class="fileinput fileinput-new apprFileinput imgGroup evidence-card"
             data-provides="fileinput">

            <div class="fileinput-preview evidence-preview" data-trigger="fileinput">
                <div class="empty-preview">
                    <i class="fas fa-image"></i>
                    <p>No Image</p>
                </div>
            </div>

            <div class="evidence-footer">
                <span class="btn btn-sm btn-outline-primary btn-file">
                    <span class="fileinput-new">Upload</span>
                    <span class="fileinput-exists">Change</span>
                    <input type="file"
                           name="images[${dataId}][]"
                           class="atarfile"
                           accept="image/png, image/jpeg">
                </span>

                <input type="hidden" name="existing_image[${dataId}][]" value="">
                <input type="hidden" name="image_id[${dataId}][]" class="image_id" value="">

                <button type="button" class="delete-btn">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>`;

    $(this).closest('.modal-body').find('.img-container').append(newImageUpload);
});


            $(document).on('click', '[data-dismiss="modal"]', function() {
                $(this).closest('.modal').modal('hide');
            });


            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();

                const url = "<?php echo e(admin_url('monthly_inspection/delete_evidence')); ?>";
                const deletId = $(this).closest('.image-upload').find('input[name^="image_id"]').val();
                const deleteButton = $(this);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to delete this? Once deleted, it cannot be recovered.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (deletId) {
                            $.ajax({
                                url: url,
                                type: "POST",
                                data: {
                                    delid: deletId,
                                    _token: "<?php echo e(csrf_token()); ?>"
                                },
                                dataType: 'json',
                                success: function(resp) {
                                    if (resp.status) {
                                        Swal.fire(
                                            'Deleted!',
                                            resp.msgs,
                                            'success'
                                        ).then(() => {
                                            deleteButton.closest(
                                                '.image-upload').remove();
                                        });
                                    } else {
                                        Swal.fire(
                                            'Error!',
                                            resp.msgs,
                                            'error'
                                        );
                                    }
                                },
                                error: function(xhr) {
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while deleting the evidence.',
                                        'error'
                                    );
                                }
                            });
                        } else {
                            Swal.fire(
                                'Deleted!',
                                'Evidence has been deleted successfully',
                                'success'
                            ).then(() => {
                                deleteButton.closest('.image-upload').remove();
                            });
                        }
                    }
                });
            });


            $(document).on("click", ".sendAtar", function(e) {
                e.preventDefault();
                const $checkbox = $(this);
                const isChecked = $checkbox.prop('checked');
                const action = isChecked ? 'send' : 'unsend';

                Swal.fire({
                    title: 'Are you sure?',
                    html: `<b>Once inspection is submitted, it will be ${action} to ATAR</b>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // User confirmed - keep the new state
                        $checkbox.prop('checked', isChecked);

                    } else {
                        // User cancelled - revert to original state
                        $checkbox.prop('checked', !isChecked);
                    }
                });
            });
            // Make sure required libraries are loaded
            document.addEventListener('DOMContentLoaded', function() {
                // Check if jQuery is loaded
                if (typeof jQuery == 'undefined') {
                    console.error('jQuery is not loaded');
                    // Load jQuery dynamically if needed
                    var script = document.createElement('script');
                    script.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
                    document.head.appendChild(script);
                }

                // Check if Bootstrap is loaded
                if (typeof $.fn.modal === 'undefined') {
                    console.error('Bootstrap is not loaded');
                    // Load Bootstrap dynamically if needed
                    var script = document.createElement('script');
                    script.src =
                        'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js';
                    document.head.appendChild(script);
                }
            });

        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\inspection\monthly_inspection\edit.blade.php ENDPATH**/ ?>