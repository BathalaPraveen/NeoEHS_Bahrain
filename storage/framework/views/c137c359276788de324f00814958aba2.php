<?php $__env->startSection('title', 'PTW GTW'); ?>
<?php $__env->startSection('pageurl', admin_url('ptw/gwt_list')); ?>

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

        <!-- Breadcrumb -->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item">Master</li>
                    <li class="breadcrumb-item active">GWT - Risk Control Measures</li>
                </ol>
            </nav>
        </div>

        <div class="card mainCard">
            <div class="card-body">
                <div class="card-header d-flex align-items-center">
                    <h5 class="card-title">GWT - Risk Control Measures List</h5>
                    <div class="ms-auto">
                     
                            <!-- <button class="btn custom-add-btn" data-bs-toggle="modal" data-bs-target="#add">
                                Add
                            </button> -->

                            <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['dataId' => '','class' => 'btn custom-add-btn','href' => ''.e(admin_url('ptw/gwt_add')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-add'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonAdd::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['style' => 'margin-left: 2px;']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Add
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
                      
                    </div>
                </div>

                <hr>

                <div class="table-responsive">
                    <table id="datatable-list"
                        class="table table-bordered table-striped datatable-list w-100">
                        <thead>
                            <tr>
                                <th><?php echo e(__('common.sno')); ?></th>
                                <th>Risk Control measures</th>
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
                    search: { placeholder: '' }
                },
                topStart: '',
                topEnd: '',
                bottomStart: '',
                bottomEnd: '',
                bottom2Start: 'info',
                bottom2End: 'paging'
            },
            ajax: {
                url: "<?php echo e(admin_url('ptw/gwt_list')); ?>",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            },
            columns: [
                {
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: true,
                },
                {
                    data: 'precaution',
                    name: 'precaution',
                    render: function (data) {
                        return data ? $('<div>').html(data).text() : '';
                    }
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
                    first: '<i class="fa fa-angle-double-left"></i>',
                    last: '<i class="fa fa-angle-double-right"></i>',
                    next: '<i class="fa fa-angle-right"></i>',
                    previous: '<i class="fa fa-angle-left"></i>',
                },
                info: "<?php echo e(__('common.dt_info')); ?>",
                infoEmpty: "<?php echo e(__('common.dt_infoEmpty')); ?>",
                infoFiltered: "<?php echo e(__('common.dt_infoFiltered')); ?>",
            },
            aLengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            buttons: [
                {
                    extend: 'collection',
                    text: '<?php echo e(__('common.export')); ?>',
                    buttons: [
                        {
                            extend: 'pdf',
                            text: '<?php echo e(__('common.pdf')); ?>',
                            action: function () {
                                var searchValue = $('#datatable-list_filter input').val();
                                window.location.href =
                                    "<?php echo e(admin_url('ptw/export/gwt_pdf')); ?>?search=" + searchValue;
                            }
                        },
                        {
                            extend: 'excel',
                            text: '<?php echo e(__('common.excel')); ?>',
                            action: function () {
                                var searchValue = $('#datatable-list_filter input').val();
                                window.location.href =
                                    "<?php echo e(admin_url('ptw/export/gwt_excel')); ?>?search=" + searchValue;
                            }
                        }
                    ]
                },
                {
                    extend: 'pageLength',
                    text: '<?php echo e(__('common.show')); ?> 10 <?php echo e(__('common.records')); ?>'
                }
            ],
        });
    });

    /* Form Validation */
    $(document).ready(function() {

        function validateForms(formId) {
            $(formId).validate({
                rules: {
                    precaution: {
                        required: true,
                        minlength: 3,
                        maxlength: 100
                    }
                },
                messages: {
                    precaution: {
                        required: "Precaution is required",
                        minlength: "Minimum 3 characters required",
                        maxlength: "Maximum 100 characters allowed"
                    }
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

        validateForms("#addForm");
        validateForms("#editForm");
    });

    /* Edit Record */
    $(document).on("click", ".edit-btn", function() {
        let id = $(this).data("id");

        $.ajax({
            url: "<?php echo e(admin_url('ptw/gtw/edit')); ?>/" + id,
            type: "GET",
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $("#edit_id").val(response.encrypted_id);
                    $("#edit_precaution").val(response.data.precaution);
                    $("#editModal").modal("show");
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\master\gwp\list.blade.php ENDPATH**/ ?>