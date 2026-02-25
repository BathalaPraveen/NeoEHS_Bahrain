<?php $__env->startSection('title', 'User Role List'); ?>
<?php $__env->startSection('pageurl', admin_url('administration/role/list')); ?>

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

                        <li class="breadcrumb-item" aria-current="page">Administrator</li>
                        <li class="breadcrumb-item active" aria-current="page">User Role</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">

                    <div class="card mainCard">
                        <div class="card-body">
                            <div class="card-header">

                                <div class="d-lg-flex align-items-center gap-3">

                                    <div class="position-relative">
                                        <h5 class="card-title">Role List</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['href' => ''.e(admin_url('administration/role/add')).'','dataId' => '','class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                                    </div>
                                </div>
                            </div>
                            <hr />


                            <div class="table-responsive">
                                <table id="datatable-list"
                                    class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th>No.</th>
                                            <th>Role ID</th>
                                            <th>Role Name</th>
                                            <th>Status</th>
                                            <th>Action</th>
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
</div>


<?php $__env->stopSection(); ?>


<?php $__env->startPush('script'); ?>
<script type="text/javascript">
    $(document).ready(function() {

        var firstTh = $(".datatable-list thead th:first");
        firstTh.removeClass("sorting_asc");

        var table = $(".datatable-list").DataTable({
            autoWidth: false,
            responsive: true,
            processing: false,
            serverSide: true,
            searching: true,
            ordering: true,
            stateSave: true,
            dom: "Bfrtip",

            layout: {
                top2Start: "buttons",
                top2End: {
                    search: {
                        placeholder: ""
                    }
                },
                topStart: "",
                topEnd: "",
                bottomStart: "",
                bottomEnd: "",
                bottom2Start: "info",
                bottom2End: "paging"
            },

            ajax: {
                url: "<?php echo e(admin_url('administration/role/list')); ?>",
                type: "POST",
                headers: {
                    "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content")
                },
                data: function(d) {
                    d.user_role = $("#user_role").val();
                    d.start_date = $("#start_date").val();
                    d.end_date = $("#end_date").val();
                }
            },

            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: true,
                },
                {
                    data: 'role_id',
                    name: 'role_id'
                },
                {
                    data: 'role_name',
                    name: 'role_name'
                },


                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                },
            ],

            language: {
                paginate: {
                    first: "<i title='<?php echo e(__('common.first')); ?>' class='fa fa-angle-double-left'></i>",
                    last: "<i title='<?php echo e(__('common.last')); ?>' class='fa fa-angle-double-right'></i>",
                    next: "<i title='<?php echo e(__('common.next')); ?>' class='fa fa-angle-right'></i>",
                    previous: "<i title='<?php echo e(__('common.previous')); ?>' class='fa fa-angle-left'></i>"
                },
                info: "<?php echo e(__('common.dt_info')); ?>",
                infoEmpty: "<?php echo e(__('common.dt_infoEmpty')); ?>",
                infoFiltered: "<?php echo e(__('common.dt_infoFiltered')); ?>"
            },

            aLengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],

            buttons: [{
                    extend: "collection",
                    text: "<?php echo e(__('common.export')); ?>",
                    buttons: [{
                            extend: "pdf",
                            text: "<?php echo e(__('common.pdf')); ?>",
                            action: function() {
                                window.location.href =
                                    "<?php echo e(admin_url('administration/role/export/pdf')); ?>" +
                                    "?search=" + $("#datatable-list_filter input").val() +
                                    "&user_role=" + $("#user_role").val() +
                                    "&start_date=" + $("#start_date").val() +
                                    "&end_date=" + $("#end_date").val();
                            }
                        },
                        {
                            extend: "excel",
                            text: "<?php echo e(__('common.excel')); ?>",
                            action: function() {
                                window.location.href =
                                    "<?php echo e(admin_url('administration/role/export/excel')); ?>" +
                                    "?search=" + $("#datatable-list_filter input").val() +
                                    "&user_role=" + $("#user_role").val() +
                                    "&start_date=" + $("#start_date").val() +
                                    "&end_date=" + $("#end_date").val();
                            }
                        }
                    ]
                },
                {
                    extend: "pageLength",
                    text: "<?php echo e(__('common.show')); ?> 10 <?php echo e(__('common.records')); ?>"
                }
            ]
        });

        table.on("length.dt", function(e, settings, len) {
            $(".buttons-page-length span").text(
                "<?php echo e(__('common.show')); ?> " + len + " <?php echo e(__('common.records')); ?>"
            );
        });

        $(document).on("click", "#searchform", function() {
            table.draw();
        });

        $(document).on("click", "#resetform", function() {
            $("#formsearch .single-select").val("").trigger("change");
            setTimeout(function() {
                table.draw();
            }, 150);
        });

        $(document).on('click', '.statusChange', function() {

            var id = $(this).data('id');
            var types = $(this).data('type');
            if (types == 1) {
                var title = 'Do you want to In-Activate this Role';
                var text = 'In-Activate';
                var btncolor = '#dc3545'

            } else {
                var title = 'Do you want to Activate this Role';
                var text = 'Activate';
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
                        url: "<?php echo e(admin_url('administration/role/status')); ?>",
                        type: 'post',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                .attr('content')
                        },
                        data: {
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
    });
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\master\role\list.blade.php ENDPATH**/ ?>