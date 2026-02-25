<?php $__env->startSection('title', 'Assignee List'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/training/assigneelist')); ?>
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
                        <li class="breadcrumb-item" aria-current="page">HSE Training Management</li>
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
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('trng/training/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    <div class="card-body">


                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th><?php echo e(__('common.sno')); ?></th>
                                        <th>Training ID</th>
                                        <th>Employee ID</th>
                                        <th>Employee Name</th>
                                        <th>Unit</th>
                                        <th>Designation</th>
                                        <th>Attendance</th>
                                        <th><?php echo e(__('common.created_at')); ?></th>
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

<div class="modal fade" id="assessmentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content" id="assessmentModalContent"></div>
    </div>
</div>


<div class="modal fade" id="feedbackModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content" id="feedbackModalContent"></div>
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
                ajax: "<?php echo e(admin_url('trng/training/assigneelist')); ?>",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                        .attr('content')
                },
                data: function(d) {
                     d.dashboard_comp = "<?php echo e(request('company_id')); ?>";
                    d.dashboard_loc = "<?php echo e(request('location_id')); ?>";
                    d.dashboard_unit = "<?php echo e(request('unit_id')); ?>";
                    d.dashboard_dept = "<?php echo e(request('department_id')); ?>";
                    d.dashboard_start_date = "<?php echo e(request('dashboard_start_date')); ?>";
                    d.dashboard_end_date = "<?php echo e(request('dashboard_end_date')); ?>"; 
                                         d.draft = "<?php echo e(request('draft')); ?>";
                  
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: true,
                },
                {
                    data: 'tr_uni_id',
                    name: 'tr_uni_id',
                },
                {
                    data: 'emp_id',
                    name: 'emp_id',
                },
                {
                    data: 'emp_name',
                    name: 'emp_name',
                },
                {
                    data: 'unit_name',
                    name: 'unit_name',
                },
                {
                    data: 'design_name',
                    name: 'design_name',
                },
                {
                    data: 'attendence_status',
                    name: 'attendence_status',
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
                                dashboard_comp = "<?php echo e(request('company_id')); ?>";
                                dashboard_loc = "<?php echo e(request('location_id')); ?>";
                                dashboard_unit = "<?php echo e(request('unit_id')); ?>";
                                dashboard_dept = "<?php echo e(request('department_id')); ?>";
                                dashboard_start_date = "<?php echo e(request('dashboard_start_date')); ?>";
                                dashboard_end_date = "<?php echo e(request('dashboard_end_date')); ?>";
                                                                draft = "<?php echo e(request('draft')); ?>";

                                                           

                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "<?php echo e(admin_url('trng/training/assignee/export/pdf')); ?>" +
                                    '?search=' + searchValue +
                                    '&dashboard_comp=' + dashboard_comp +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_dept=' + dashboard_dept +
                                    '&dashboard_start_date=' + dashboard_start_date +
                                                                       '&draft=' + draft +

                                    '&dashboard_end_date=' + dashboard_end_date;
                                  
                                  

                            }
                        },
                        {
                            extend: 'excel',
                            text: "<?php echo e(__('common.excel')); ?>",
                            action: function(e, dt, button, config) {
                                var searchValue = $('#datatable-list_filter input').val();
                                 dashboard_comp = "<?php echo e(request('company_id')); ?>";
                                dashboard_loc = "<?php echo e(request('location_id')); ?>";
                                dashboard_unit = "<?php echo e(request('unit_id')); ?>";
                                dashboard_dept = "<?php echo e(request('department_id')); ?>";
                                dashboard_start_date = "<?php echo e(request('dashboard_start_date')); ?>";
                                dashboard_end_date = "<?php echo e(request('dashboard_end_date')); ?>";
                                                                draft = "<?php echo e(request('draft')); ?>";

                              
                              
                           
                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "<?php echo e(admin_url('trng/training/assignee/export/excel')); ?>" +
                                    '?search=' + searchValue +
                                       '&dashboard_comp=' + dashboard_comp +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_dept=' + dashboard_dept +
                                                                       '&draft=' + draft +

                                    '&dashboard_start_date=' + dashboard_start_date +
                                    '&dashboard_end_date=' + dashboard_end_date;
                                   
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

            $('#formsearch')[0].reset();

            $('.select2').val(null).trigger('change');

            $('#start_date').datepicker('update', '');
            $('#end_date').datepicker('update', '');

            table.draw();
        });

    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\training\assigneelist.blade.php ENDPATH**/ ?>