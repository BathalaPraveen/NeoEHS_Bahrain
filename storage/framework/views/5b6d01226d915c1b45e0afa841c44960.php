<?php $__env->startSection('title', 'Edit Department'); ?>
<?php $__env->startSection('pageurl', admin_url('department/list')); ?>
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

                        <li class="breadcrumb-item" aria-current="page">Master</li>
                        <li class="breadcrumb-item" aria-current="page">Department</li>
                        <li class="breadcrumb-item active" aria-current="page">Department Add</li>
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
                                        <h5 class="card-title">Department Add</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('department/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form id="departmentedit" novalidate method="POST"
                                action="<?php echo e(admin_url('department/edit/submit')); ?>" autocomplete="off">

                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" id="id" value="<?php echo e(encryptId($department->id)); ?>">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Unit ID</label>
                                                    <input type="text" name="department_id" class="form-control"
                                                        placeholder="Department ID" value="<?php echo e($department->department_id); ?>"
                                                        readonly>
                                                    <span class="invalid-feedback" id="deparment_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                    <select name="company_id" id="company_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option <?php if($department->company_id == $company->id): ?> selected
                                                            <?php endif; ?> value="<?php echo e(encryptId($company->id)); ?>">
                                                            <?php echo e($company->company_name); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                    <span class="invalid-feedback" id="company_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                    <select name="location_id" id="location_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                                    </select>
                                                    <span class="invalid-feedback" id="location_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                    <select name="unit_id" id="unit_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                                    </select>
                                                    <span class="invalid-feedback" id="unit_id_error"></span>
                                                </div>
                                            </div>


                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                    <input type="text" name="department_name" id="department_name"
                                                        class="form-control" placeholder="Department Name" value="<?php echo e($department->department_name); ?>">
                                                    <span class="invalid-feedback" id="unit_name_error"></span>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mb-3 text-end">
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
    <!--end row-->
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
    $(document).ready(function() {
        var initialCompanyId = $('#company_id').val();
        var preselectedLocationId = "<?php echo e(encryptId($department->location_id) ?? '0'); ?>";
        var preselectedUnitId = "<?php echo e(encryptId($department->unit_id) ?? '0'); ?>";
        if (initialCompanyId) {
            fetchLocations(initialCompanyId, preselectedLocationId, function() {
                var location_id = preselectedLocationId;
                fetchUnits(location_id, preselectedUnitId);

            });
        }
        $('#company_id').on('change', function() {
            var company_id = $(this).val();
            fetchLocations(company_id, preselectedLocationId, function() {
                $('#location_id').trigger('change');
            });
        });
        $('#location_id').on('change', function() {
            var location_id = $(this).val();
            fetchUnits(location_id, preselectedUnitId, function() {
                $('#unit_id').trigger('change');
            });
        });

        function fetchLocations(company_id, preselectedLocationId, callback) {
            if (company_id) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list/')); ?>" + company_id + '/' +
                        preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#location_id').empty().append(
                            '<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedLocationId) ?
                                'selected' : '';
                            $('#location_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">Select Location</option>');
            }
        }

        function fetchUnits(location_id, preselectedUnitId, callback) {
            if (location_id) {
                $.ajax({
                    url: "<?php echo e(admin_url('unit/ajax-list/')); ?>" + location_id + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedUnitId) ? 'selected' :
                                '';
                            $('#unit_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">Select Unit</option>');
            }
        }
    });
    $(function() {
        $.validator.addMethod("pattern", function(value, element, param) {
            if (this.optional(element)) return true;
            if (typeof param === "string") param = new RegExp(param);
            return param.test(value);
        }, "Invalid format.");
        $('#departmentedit').validate({
            rules: {
                company_id: {
                    required: true,
                },
                location_id: {
                    required: true,
                },
                unit_id: {
                    required: true,
                },
                department_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 70,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                    remote: {
                        url: "<?php echo e(admin_url('department/unique')); ?>",
                        type: 'post',
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            company_id: function() {
                                return $('#company_id').val();
                            },
                            location_id: function() {
                                return $('#location_id').val();
                            },
                            unit_id: function() {
                                return $('#unit_id').val();
                            },
                            department_name: function() {
                                return $('#department_name').val();
                            },
                            id: function() {
                                return $('#id').val();
                            }
                        }
                    }
                },

            },
            messages: {
                company_id: {
                    required: "<?php echo e(__('Company Name is Required')); ?>",
                },
                location_id: {
                    required: "<?php echo e(__('Location Name is Required')); ?>",
                },
                unit_id: {
                    required: "<?php echo e(__('Unit Name is Required')); ?>",
                    minlength: "<?php echo e(__('common.validate_min_length')); ?>",
                },
                department_name: {
                    required: "<?php echo e(__('Department  Name is Required')); ?>",
                    minlength: "<?php echo e(__('common.validate_min_length')); ?>",
                    maxlength: "Maximum Characters should not exceed 70",
                    pattern: "The first three characters must be alphanumeric.",
                    remote: "<?php echo e(__('Department Name should be unique')); ?>"
                },

            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                form.submit();
            },
            invalidHandler: function(event, validator) {
                var errors = validator.numberOfInvalids();
                validator.errorList.forEach(function(error) {});
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\master\department\edit.blade.php ENDPATH**/ ?>