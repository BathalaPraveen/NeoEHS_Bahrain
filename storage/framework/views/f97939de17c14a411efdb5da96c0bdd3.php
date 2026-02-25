<?php $__env->startSection('title', 'Maintanence Report'); ?>
<?php $__env->startSection('pageurl', admin_url('machinary/report')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        @media (max-width: 768px) {
            .filter-button {
                display: block;
                width: 100%;
                font-size: 14px;
                margin-bottom: 10px;
                padding: 8px 0;
                text-align: center;
            }
        }

        .custom-btn {
            border-radius: 7px;
            background-color: #262b66;
            color: white;
        }

        .custom-btn:hover {
            background-color: #262b66;
            color: white;
        }

        .custom-btn:focus {
            background-color: #262b66;
            color: white;
        }

        .modal-header {
            background-color: #262b66;
            color: white;
            border-bottom: none;
        }

        .modal-header .modal-title {
            color: white;
            font-size: 20px;
        }

        .modal-header .btn-close {
            filter: invert(1);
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
                            <li class="breadcrumb-item" aria-current="page">Machinery Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Maintanence Report </li>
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
                                        <h5 class="card-title">Maintanence Report List</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(CheckUserPermission('add')): ?>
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

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="card">
                                <div class="card-body">
                                    

                                    <div class="table-responsive">
                                        <table id="datatable-list"
                                            class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                            <thead class="thead-primary">
                                                <tr>
                                                    <th><?php echo e(__('common.sno')); ?></th>
                                                    <th>Schedule ID</th>
                                                    <th>Machine Name</th>
                                                    <th>Engineer Name</th>
                                                    <th>Maintenance Date</th>
                                                    <th>Maintenance Type</th>
                                                    <th>Spart Parts</th>
                                                    <th><?php echo e(__('common.created_date')); ?></th>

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
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript">
        $('#start_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });

        $('#end_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });
         $('#maintanace_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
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
                    url: "<?php echo e(admin_url('machinary/report')); ?>",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.searchextra = $('#search_form').serializeArray();
                        d.machine_name = $('#machine_name').val();
                        d.engineer_name = $('#engineer_name').val();
                        d.maintenance_type = $('#maintenance_type').val();
                        d.maintanace_date = $('#maintanace_date').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.status = $('#status').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'schedule_un_id',
                        name: 'schedule_un_id'
                    },
                    {
                        data: 'machine_name',
                        name: 'machine_name'
                    }, {
                        data: 'engineer_name',
                        name: 'engineer_name'
                    },
                    {
                        data: 'maintenance_date',
                        name: 'maintenance_date'
                    },
                    {
                        data: 'maintenance_type',
                        name: 'maintenance_type'
                    },
                    {
                        data: 'spare_parts',
                        name: 'spare_parts'
                    },
                    {
                        data: 'created_date',
                        name: 'created_date'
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
                                    machine_name = $('#machine_name').val();
                                    engineer_name = $('#engineer_name').val();
                                    maintenance_type = $('#maintenance_type').val();
                                    maintanace_date = $('#maintanace_date').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    status = $('#status').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =

                                        "<?php echo e(admin_url('machinary/report/export/pdf')); ?>" +
                                        '?search=' + searchValue +
                                        '&machine_name=' + machine_name +
                                        '&engineer_name=' + engineer_name +
                                        '&maintenance_type=' + maintenance_type +
                                        '&maintanace_date=' + maintanace_date +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status;
                                }
                            },
                            {
                                extend: 'excel',
                                text: '<?php echo e(__('common.excel')); ?>',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    machine_name = $('#machine_name').val();
                                    engineer_name = $('#engineer_name').val();
                                    maintenance_type = $('#maintenance_type').val();
                                    maintanace_date = $('#maintanace_date').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    status = $('#status').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();

                                    window.location.href =
                                        "<?php echo e(admin_url('machinary/report/export/excel')); ?>" +

                                        '?search=' + searchValue +
                                        '&machine_name=' + machine_name +
                                        '&engineer_name=' + engineer_name +
                                        '&maintenance_type=' + maintenance_type +
                                        '&maintanace_date=' + maintanace_date +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status;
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
                $('#formsearch .select2').val('');
                $('#formsearch .select2').trigger('change');
                $('#formsearch .dates').val('');
                $('#formsearch .dates').trigger('change');

                setTimeout(function() {
                    table.draw();
                }, 150);
            });
            /* Delete Record */


            $(document).on('click', '.recordDelete3', function() {
                var id = $(this).data('id');
                var login_id = $(this).data('login_id');
                // First confirmation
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
                            text: "Schedule  has been deleted successfully",
                            icon: "success",
                            confirmButtonText: "OK",
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then((secondResult) => {
                            if (secondResult.isConfirmed) {
                                $.ajax({
                                    url: "<?php echo e(admin_url('machinary/schedule/delete')); ?>",
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                            .attr('content')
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
                                                toast
                                                    .addEventListener(
                                                        'mouseenter',
                                                        Swal
                                                        .stopTimer)
                                                toast
                                                    .addEventListener(
                                                        'mouseleave',
                                                        Swal
                                                        .resumeTimer
                                                    )
                                            }
                                        });
                                        Toast.fire({
                                            icon: 'success',
                                            title: response.msg
                                        });
                                        table.draw();
                                    },
                                    error: function(xhr, status, error) {
                                        Swal.fire({
                                            title: "Error",
                                            text: "Something went wrong!",
                                            icon: "error",
                                            confirmButtonText: "OK"
                                        });
                                    }
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\machinery_management\report\list.blade.php ENDPATH**/ ?>