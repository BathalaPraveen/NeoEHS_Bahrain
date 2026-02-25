<?php $__env->startSection('title', 'Waste Type'); ?>
<?php $__env->startSection('pageurl', admin_url('waste_was_type/list')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        .custom-add-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }
        .custom-add-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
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
                            <li class="breadcrumb-item" aria-current="page">Master</li>
                            <li class="breadcrumb-item active" aria-current="page">Waste Type</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="col-12">
                <div class="card mainCard">
                        <div class="card-body">
                            <div class="card-header">
                                <div class="d-lg-flex align-items-center gap-3">
                                    <div class="position-relative">
                                        <h5 class="card-title">Waste Type List</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <div class="d-flex justify-content-between">
                                            <a href="" class="btn-link">
                                                <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['dataId' => '','class' => 'add btn btn-primary','href' => ''.e(admin_url('waste_was_type/add')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-add'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonAdd::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Add Waste
                                                    Type <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2381953300fb070ce42418916ede54ba)): ?>
<?php $attributes = $__attributesOriginal2381953300fb070ce42418916ede54ba; ?>
<?php unset($__attributesOriginal2381953300fb070ce42418916ede54ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2381953300fb070ce42418916ede54ba)): ?>
<?php $component = $__componentOriginal2381953300fb070ce42418916ede54ba; ?>
<?php unset($__componentOriginal2381953300fb070ce42418916ede54ba); ?>
<?php endif; ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="table-responsive">
                                <table id="datatable-list"
                                    class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th><?php echo e(__('common.sno')); ?></th>
                                            <th>Waste Category Name</th>
                                            <th>Waste Sub Category</th>
                                            <th>Waste Type Name</th>
                                            <th><?php echo e(__('common.created_date')); ?></th>
                                            <th><?php echo e(__('common.action')); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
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
        <script type="text/javascript">
            $(document).ready(function() {
                var firstTh = $('.datatable-list thead th:first');
                firstTh.removeClass('sorting_asc');
            });
            $(function() {
                /* Datatable */
                var table = $('.datatable-list').DataTable({
                    autoWidth: false,
                    responsive: true,
                    processing: false,
                    serverSide: true,
                    searching: true,
                    ordering: true,
                    stateSave: true,
                    dom: 'Bfrtip',
                    layout: {
                        top2Start: 'buttons',
                        top2End: {
                            search: {
                                placeholder: ''
                            }
                        },
                        topStart: '',
                        topEnd: '',
                        bottomStart: '',
                        bottomEnd: '',
                        bottom2Start: 'info',
                        bottom2End: 'paging'
                    },
                    ajax: {
                        url: "<?php echo e(admin_url('waste_was_type/list')); ?>",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                .attr('content')
                        },
                        data: function(d) {
                            d.user_role = $('#user_role').val();
                            d.start_date = $('#start_date').val();
                            d.end_date = $('#end_date').val();
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: true,
                        },
                        {
                            data: 'was_main_cat_name',
                            name: 'was_main_cat_name',
                        },
                        {
                            data: 'was_sub_cat_name',
                            name: 'was_sub_cat_name',
                        },
                        {
                            data: 'was_waste_type_name',
                            name: 'was_waste_type_name',
                        },
                        {
                            data: 'created_at',
                            name: 'created_at',
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                        },
                    ],
                    language: {
                        paginate: {
                            first: '<i title="<?php echo e(__('common.first')); ?>" class="fa fa-angle-double-left" aria-hidden="true"></i>',
                            last: '<i title="<?php echo e(__('common.last')); ?>" title="Next" class="fa fa-angle-double-right" aria-hidden="true"></i>',
                            next: '<i title="<?php echo e(__('common.next')); ?>" class="fa fa-angle-right" aria-hidden="true"></i>',
                            previous: '<i title="<?php echo e(__('common.previous')); ?>" class="fa fa-angle-left" aria-hidden="true"></i>',
                        },
                        "info": "<?php echo e(__('common.dt_info')); ?>",
                        "infoEmpty": "<?php echo e(__('common.dt_infoEmpty')); ?>",
                        "infoFiltered": "<?php echo e(__('common.dt_infoFiltered')); ?>",
                    },
                    aLengthMenu: [
                        [10, 25, 50, 100],
                        [10, 25, 50, 100]
                    ],
                    buttons: [{
                            extend: 'collection',
                            text: '<?php echo e(__('common.export')); ?>',
                            buttons: [{
                                    extend: 'pdf',
                                    text: '<?php echo e(__('common.pdf')); ?>',
                                    action: function(e, dt, button, config) {
                                        var searchValue = $('#datatable-list_filter input').val();
                                        $(".dt-button").removeClass('processing');
                                        $('body').click();
                                        window.location.href =
                                            "<?php echo e(admin_url('waste_was_type/export/pdf')); ?>" +
                                            '?search=' + searchValue;
                                    }
                                },
                                {
                                    extend: 'excel',
                                    text: '<?php echo e(__('common.excel')); ?>',
                                    action: function(e, dt, button, config) {
                                        var searchValue = $('#datatable-list_filter input').val();
                                        $(".dt-button").removeClass('processing');
                                        $('body').click();
                                        window.location.href =
                                            "<?php echo e(admin_url('waste_was_type/export/excel')); ?>" +
                                            '?search=' + searchValue;
                                    }
                                },
                            ]
                        },
                        {
                            "extend": 'pageLength',
                            "text": '<?php echo e(__('common.show')); ?> 10 <?php echo e(__('common.records')); ?>'
                        }
                    ],
                });
                table.on('length.dt', function(e, settings, len) {
                    var text = '<?php echo e(__('common.show')); ?> ' + len + ' <?php echo e(__('common.records')); ?>';
                    $('.buttons-page-length').find('span').text(text);
                });
                $(document).on('click', '#searchform', function() {
                    table.draw();
                });
                $(document).on('click', '#resetform', function() {
                    $('#formsearch .single-select').val('');
                    $('#formsearch .single-select').trigger('change');
                    setTimeout(function() {
                        table.draw();
                    }, 150);
                });
                /* Delete Record */
                $(document).on('click', '.recordDeletewaste', function() {
                    var categoryId = $(this).data('category');
                    var subcategoryId = $(this).data('subcategory');
                    var login_id = $(this).data('login_id');
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You want to delete",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Yes",
                        cancelButtonText: "No"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: "Success",
                                text: "Waste Type has been deleted successfully",
                                icon: "success",
                                confirmButtonText: "OK",
                                allowOutsideClick: false,
                                allowEscapeKey: false
                            }).then(() => {
                                $.ajax({
                                    url: "<?php echo e(admin_url('waste_was_type/delete')); ?>",
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                            .attr('content')
                                    },
                                    data: {
                                        category_id: categoryId,
                                        subcategory_id: subcategoryId,
                                        login_id: login_id
                                    },
                                    success: function(response) {
                                        Swal.fire({
                                            toast: true,
                                            position: 'top-right',
                                            showConfirmButton: false,
                                            timer: 3000,
                                            timerProgressBar: true,
                                            icon: 'success',
                                            title: response.msg
                                        });
                                        table.draw();
                                    },
                                    error: function(xhr) {
                                        Swal.fire("Error", xhr.responseJSON?.msg ||
                                            "Something went wrong", "error");
                                    }
                                });
                            });
                        }
                    });
                });
            });
            $(document).ready(function() {
                function validateForms(formId) {
                    $(formId).validate({
                        rules: {
                            was_main_cat_name: {
                                required: true,
                                minlength: 3,
                                maxlength: 100,
                                pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                            },
                        },
                        messages: {
                            was_main_cat_name: {
                                required: "Waste Category is required",
                                minlength: "Minimum 3 characters required",
                                maxlength: "Maximum 100 characters allowed",
                                pattern: "The first three characters must be alphanumeric.",
                            },
                        },
                        errorElement: 'span',
                        errorPlacement: function(error, element) {
                            error.addClass('invalid-feedback');
                            element.closest('.mb-2').append(error);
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
                }
                validateForms("#waste_category");
                validateForms("#edit_waste_category");
            });
            $(document).on("click", ".edit-btn", function() {
                let id = $(this).data("id");
                $.ajax({
                    url: "<?php echo e(admin_url('waste_category/edit')); ?>/" + id,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $("#edit_id").val(response.encrypted_id);
                            $("#was_main_cat_name").val(response.data.was_main_cat_name);
                            $("#editModal").modal("show");
                        } else {
                            alert("Data not found!");
                        }
                    },
                    error: function() {
                        alert("Error fetching data.");
                    }
                });
            });
        </script>
    <?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\waste_management\waste_wastype\list.blade.php ENDPATH**/ ?>