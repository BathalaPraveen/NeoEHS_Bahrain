<?php $__env->startSection('title', 'Chemical Issue'); ?>
<?php $__env->startSection('pageurl', admin_url('chemical/issue/list')); ?>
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
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Chemical Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="<?php echo e(admin_url('chemical/issue/list')); ?>"
                                    class="">Issue Chemical List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Issue Chemical Add</li>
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
                                            <h5 class="card-title">Add Issue Chemical</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('chemical/issue/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="safetppeadd"
                                                action="<?php echo e(admin_url('chemical/issue/submit')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <div class="row">
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Basic Details</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Issued Date </label>
                                                                    <input type="text" readonly name="reported_date"
                                                                        id='reported_date' class="form-control"
                                                                        value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Issued By</label>
                                                                    <input type="text" readonly name="DES_NAME"
                                                                        id='DES_NAME' class="form-control"
                                                                        value="<?php echo e($username); ?>">
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="user_id" id='user_id'
                                                                class="form-control" value="<?php echo e($user_id); ?>">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Operating Management Details</label>
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                                    <select name="cont_company" id="cont_company"
                                                                        class=" form-control select2"
                                                                        style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_comp')); ?></option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <option value="<?php echo e(encryptId($company->id)); ?>">
                                                                                <?php echo e($company->company_name); ?></option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                                    <select name="cont_location" id="cont_location"
                                                                        class=" form-control select2"
                                                                        style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_loc')); ?></option>
                                                                    </select>
                                                                    <span class="text-danger cont_location_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                                    <select name="cont_unit" id="cont_unit"
                                                                        class=" form-control select2"
                                                                        style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_unit')); ?></option>
                                                                    </select>
                                                                    <span class="text-danger cont_unit_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                                    <select name="cont_dept" id="cont_dept"
                                                                        class=" form-control select2"
                                                                        style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_dept')); ?></option>
                                                                    </select>
                                                                    <span class="text-danger cont_dept_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Chemical Item List
                                                            </label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Employee Name</label>
                                                                    <select name="employee" id="employee"
                                                                        class="form-control select2"
                                                                        style="width: 100%">
                                                                        <option value="">Select Employee Name
                                                                        </option>
                                                                        
                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Category</label>
                                                                    <select name="category" id="category"
                                                                        class="form-control select2 cat_id"
                                                                        style="width: 100%">
                                                                        <option value="">Select Category</option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <option value="<?php echo e($value->id); ?>">
                                                                                <?php echo e($value->category); ?></option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>


                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require "> SubCategory</label>
                                                                    <select name="subcategory" id="subcategory"
                                                                        class="form-control select2 subcat"
                                                                        style="width: 100%">
                                                                        <option value="">Select SubCategory</option>

                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-4">
                                                                <div class="col-md-12">
                                                                    <table id="chemicalTable" class="table table-bordered"
                                                                        id="chemicalTable">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Supplier Name</th>
                                                                                <th>Chemical Name</th>
                                                                                <th>Chemical Image</th>
                                                                                <th>Total Quantity</th>
                                                                                <th>Balance Quantity</th>
                                                                                <th>Quantity Issued</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td colspan="6" class="text-center">
                                                                                    Select a
                                                                                    subcategory to load data</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="submit-button" style="text-align:center;">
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

        $(document).ready(function() {
            $(document).on('change', '.cat_id', function() {
                var catId = $(this).val();

                $('#subcategory').empty()
                    .append($('<option>', {
                        value: '',
                        text: 'Select subcategory'
                    }));

                if (catId) {
                    getSubcategoryData(catId);
                }
            });

            function getSubcategoryData(catId) {
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(admin_url('chemical/stock/getsub')); ?>",
                    data: {
                        catId: catId
                    },
                    dataType: 'json',
                    success: function(data) {
                        $.each(data, function(i, item) {
                            $('#subcategory').append(
                                $('<option>', {
                                    value: item.id,
                                    text: item.subcategory
                                })
                            );
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching subcategories:", status, error);
                    }
                });
            }

            $(document).on('change', '.subcat', function() {
                var subcatId = $(this).val();


                if (subcatId) {
                    getChemicalData(subcatId);
                }
            });

            function getChemicalData(subcatId) {
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(admin_url('chemical/issue/getchemdataall')); ?>",
                    data: {
                        subcatId: subcatId
                    },
                    success: function(response) {
                        console.log(response);

                        var tableBody = $('#chemicalTable tbody');
                        tableBody.empty();

                        if (response.length > 0) {
                            $.each(response, function(index, item) {
                                var row = `<tr>
                            <td>${item.company_name}</td>
                            <td>${item.chemical}</td>
                            <td><img src="<?php echo e(asset('')); ?>/${item.chemical_filepath}" width="50" height="50"></td>
                            <td>${item.total_quantity}</td>
                            <td>${item.balance_quantity}</td>
                            <td>
                         <input type="number" name="stock[${index}][chem_quantity]"
                         class="form-control chem_quantity "
                         data-issued="${item.balance_quantity}"
                         value="" min="0" autocomplete="off"

                            style="width: 100px; height: 45px; border-radius: 8px; border: 1px solid #ccc; padding: 5px;">

                            <input type="hidden" name="stock[${index}][fk_chem_id]" value="${item.fk_chem_id}">
                            <input type="hidden" name="stock[${index}][fk_supplier_id]" value="${item.fk_supplier_id}">
                            <input type="hidden" name="stock[${index}][auto_id]" value="${item.id}">

                            </td>
                            </tr>`;
                                tableBody.append(row);
                            });


                        } else {
                            tableBody.append(
                                '<tr><td colspan="6" class="text-center">No data available</td></tr>'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error occurred: ", status, error);
                    }
                });
            }

            $(document).on('input', '.chem_quantity', function() {
                var issuedQty = parseInt($(this).data('issued')) || 0;
                var enteredQty = parseInt($(this).val()) || 0;
                // alert(issuedQty);

                if (enteredQty <= 0) {
                    $(this).val(0);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning!',
                        text: 'Please enter value between 0 and Balance Quantity ',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                }


                if (enteredQty > issuedQty) {
                    $(this).val(issuedQty);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: 'Please enter value less than or equal to Balance Quantity',
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'

                    });
                }
            });

            $('#safetppeadd').validate({
                rules: {
                    'category': {
                        required: true,
                    },
                    'subcategory': {
                        required: true,
                    },
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true,
                    },
                    cont_location: {
                        required: true
                    },
                    cont_dept: {
                        required: true

                    },
                    employee: {
                        required: true

                    }

                },
                messages: {

                    'category': {
                        required: "Category is required",

                    },
                    'subcategory': {
                        required: "SubCategory is required",

                    },
                    cont_company: {
                        required: "Company is Required"
                    },
                    cont_unit: {
                        required: "Unit is required"
                    },
                    employee: {
                        required: "Employee is required"
                    },
                    cont_location: {
                        required: "Location is required"
                    },
                    cont_dept: {
                        required: "Departmnet is required"

                    }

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
                    if ($(form).valid()) {
                        form.submit();
                    }
                    return false;
                }
            });
        });
        $(document).ready(function() {
            $(document).on('click', '.delete-chemical', function() {
                if ($('.equip_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'At least one chemical is required',
                        confirmButtonText: 'OK'
                    });
                } else {
                    $(this).closest('.equip_box').remove();
                }
            });
        });
        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching locations. Please try again.');
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">Select Location</option>');
                $('#cont_location').trigger('change.');
            }
        });
        $(document).on('change', '#cont_location', function() {
            var locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: "<?php echo e(admin_url('unit/ajax-list')); ?>/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching unit. Please try again.');
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                $('#cont_unit').trigger('change.');
            }
        });
        $(document).on('change', '#cont_unit', function() {
            var departmentId = $(this).val();
            if (departmentId) {
                $.ajax({
                    url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + departmentId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_dept').empty().append(
                            '<option value="">Select Department</option>');
                        $.each(data, function(key, value) {
                            $('#cont_dept').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_dept').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Department. Please try again.');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#cont_dept').trigger('change.');
            }
        });
        $(document).on('change', '#cont_dept', function() {
            var empId = $(this).val();
            getEmployee(empId)
        });

        function getEmployee(empId) {
            var url = "<?php echo e(admin_url('chemical/issue/getEmployee')); ?>";

            var data = {
                empId: empId,
                _token: '<?php echo e(csrf_token()); ?>'
            };
            $.ajax({
                type: 'GET',
                url: url,
                data: data,
                cache: false,
                success: function(response) {
                    var $employeeSelect = $('#employee');
                    $employeeSelect.empty().append('<option value="">Select Employee Name</option>');

                    $.each(response, function(index, employee) {
                        $employeeSelect.append(
                            $('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            })
                        );
                    });

                    var specificEmployee = '';
                    if (specificEmployee !== '') {
                        $employeeSelect.val(specificEmployee).prop('disabled', true);
                    }
                },
                error: function(xhr) {
                    console.log("Error fetching employee list", xhr);
                }
            });
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\chemical\issue\add.blade.php ENDPATH**/ ?>