<?php $__env->startSection('title', 'Assignee List'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/visitor/assignview')); ?>
<?php $__env->startSection('content'); ?>

<div class="main-content app-content">
    <div class="container-fluid">

        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Training Management</li>
                        <li class="breadcrumb-item" aria-current="page">Visitor Induction</li>
                        <li class="breadcrumb-item active" aria-current="page">Assignee List</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <div class="position-relative">
                                <h5 class="card-title">Assignee List</h5>
                            </div>
                            <div class="ms-auto">
                                <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('trng/visitor/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    <input type="hidden" name="visitor_id" id="visitor_id" value="<?php echo e($visitor_id); ?>">

                    <div class="card-body">


                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th><?php echo e(__('common.sno')); ?></th>
                                        <th>Induction ID</th>
                                        <th>Visitor Name</th>
                                        <th>Signature Uploaded</th>
                                        <th>PPE</th>
                                        <th>Allowed / Not Allowed</th>
                                        <th>Remarks</th>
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


<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script type="text/javascript">
    $(document).ready(function() {
        var firstTh = $('.datatable-list thead th:first');
        firstTh.removeClass('sorting_asc');
    });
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
                ajax: "<?php echo e(admin_url('trng/visitor/assignview/' . $visitor_id)); ?>",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                        .attr('content')
                },
                data: function(d) {
                    
                    d.dashboard_comp = $('#dashboard_comp').val();
                    d.dashboard_unit = $('#dashboard_unit').val();
                    d.dashboard_loc = $('#dashboard_loc').val();
                    d.dashboard_dept = $('#dashboard_dept').val();
                    d.dashboard_month = $('#dashboard_month').val();
                    d.visitor_id = $('#visitor_id').val();
                 

                    // dashboard filters
                    d.dashboard_obsstatus = "<?php echo e(request('dashboard_obsstatus')); ?>";
                    d.dashboard_month = "<?php echo e(request('dashboard_month')); ?>";
                    d.company_id = "<?php echo e(request('company_id')); ?>";
                    d.location_id = "<?php echo e(request('location_id')); ?>";
                    d.unit_id = "<?php echo e(request('unit_id')); ?>";
                    d.department_id = "<?php echo e(request('department_id')); ?>";

                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: true,
                },
                {
                    data: 'vst_uni_id',
                    name: 'vst_uni_id',
                },
                {
                    data: 'name',
                    name: 'name',
                },
                {
                    data: 'vst_image',
                    name: 'vst_image',
                },
                {
                    data: 'ppe',
                    name: 'ppe',
                },
                {
                    data: 'is_allowed',
                    name: 'is_allowed',
                },

                {
                    data: 'remarks',
                    name: 'remarks',
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                }

            ],
            language: {
                paginate: {
                    first: '<i title="<?php echo e(__('common.first ')); ?>" class="fa fa-angle-double-left" aria-hidden="true"></i>',
                    last: '<i title="<?php echo e(__('common.last ')); ?>" class="fa fa-angle-double-right" aria-hidden="true"></i>',
                    next: '<i title="<?php echo e(__('common.next ')); ?>" class="fa fa-angle-right" aria-hidden="true"></i>',
                    previous: '<i title="<?php echo e(__('common.previous ')); ?>" class="fa fa-angle-left" aria-hidden="true"></i>',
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
                    text: "<?php echo e(__('common.export')); ?>",
                    buttons: [{
                            extend: 'pdf',
                            text: "<?php echo e(__('common.pdf')); ?>",
                            action: function(e, dt, button, config) {
                                var searchValue = $('#datatable-list_filter input').val();
                               
                                dashboard_comp = $('#dashboard_comp').val();
                                dashboard_unit = $('#dashboard_unit').val();
                                dashboard_loc = $('#dashboard_loc').val();
                                dashboard_dept = $('#dashboard_dept').val();
                                dashboard_month = $('#dashboard_month').val();
                                dashboard_risktype = $('#dashboard_risktype').val();
                                dashboard_obsstatus = $('#dashboard_obsstatus').val();
                                visitor_id = $('#visitor_id').val();





                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "<?php echo e(admin_url('trng/visitor/uniqueassignee/export/pdf')); ?>" +
                                    '?search=' + searchValue +
                                   
                                    '&visitor_id=' + visitor_id +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_dept=' + dashboard_dept +
                                    '&dashboard_risktype=' + dashboard_risktype +
                                    '&dashboard_obsstatus=' + dashboard_obsstatus +
                                    '&dashboard_month=' + dashboard_month +
                                    '&dashboard_obsstatus=' + dashboard_obsstatus;

                            }
                        },
                        {
                            extend: 'excel',
                            text: "<?php echo e(__('common.excel')); ?>",
                            action: function(e, dt, button, config) {
                                var searchValue = $('#datatable-list_filter input').val();
                               

                                visitor_id = $('#visitor_id').val();
                                dashboard_unit = $('#dashboard_unit').val();
                                dashboard_loc = $('#dashboard_loc').val();
                                dashboard_dept = $('#dashboard_dept').val();
                                dashboard_month = $('#dashboard_month').val();
                                dashboard_risktype = $('#dashboard_risktype').val();
                                dashboard_obsstatus = "<?php echo e(request('dashboard_obsstatus')); ?>";
                                dashboard_month = "<?php echo e(request('dashboard_month')); ?>";



                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "<?php echo e(admin_url('trng/visitor/uniqueassignee/export/excel')); ?>" +
                                    '?search=' + searchValue +
                                    '&visitor_id=' + visitor_id +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_dept=' + dashboard_dept +
                                    '&dashboard_month=' + dashboard_month +
                                    '&dashboard_risktype=' + dashboard_risktype +
                                    '&dashboard_month=' + dashboard_month +

                                    '&dashboard_obsstatus=' + dashboard_obsstatus;
                            }
                        },
                    ]
                },
                {
                    "extend": 'pageLength',
                    "text": "<?php echo e(__('common.show')); ?> 10 <?php echo e(__('common.records')); ?>"
                }
            ],

        });

        table.on('length.dt', function(e, settings, len) {
            var text = "<?php echo e(__('common.show')); ?> " + len + " <?php echo e(__('common.records')); ?>";
            $('.buttons-page-length').find('span').text(text);
        });
        $(document).on('click', '#searchform', function() {
            table.draw();
        });
        $(document).on('click', '#resetform', function() {
            $('#formsearch .select2').val('');
            $('#formsearch .select2').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
        });

    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\visitor\uniquassign_list.blade.php ENDPATH**/ ?>