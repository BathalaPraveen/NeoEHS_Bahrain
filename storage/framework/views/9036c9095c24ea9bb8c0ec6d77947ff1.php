<?php $__env->startSection('title', 'PTW HIRA'); ?>
<?php $__env->startSection('pageurl', admin_url('ptw/hira_list')); ?>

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
                        <a href="<?php echo e(admin_url('home')); ?>">
                            <i class="bx bx-home-alt"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item">PTW</li>
                    <li class="breadcrumb-item active">HIRA</li>
                </ol>
            </nav>
        </div>

        <div class="card mainCard">
            <div class="card-body">

                <!-- Header -->
                <div class="card-header d-flex align-items-center">
                    <h5 class="card-title">HIRA List</h5>
                    <?php
                    $userType = Auth::user()->user_type ?? null;
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isAdmin() || in_array($userType, PTWMASTPERMIS['reviewer'])): ?>
                    <div class="ms-auto">
                        <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['dataId' => '','class' => 'btn custom-add-btn','href' => ''.e(admin_url('ptw/hira_add')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-add'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonAdd::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            Add HIRA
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
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <hr>

                <!-- Table -->
                <div class="table-responsive">
                    <table id="datatable-list"
                        class="table table-bordered table-striped datatable-list w-100">
                        <thead>
                            <tr>
                                <th><?php echo e(__('common.sno')); ?></th>
                                <th>Permit Type</th>
                                <th>HIRA Number</th>
                                <th>Approval Status</th>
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

        var table = $('.datatable-list').DataTable({
            autoWidth: false,
            responsive: true,
            processing: true,
            serverSide: true,
            searching: true,
            ordering: true,
            stateSave: true,
            dom: 'Bfrtip',

            ajax: {
                url: "<?php echo e(admin_url('ptw/hira_list')); ?>",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            },

            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'permit',
                    name: 'permit'
                },
                {
                    data: 'hira',
                    name: 'hira'
                },
                {
                    data: 'approve_status',
                    name: 'approve_status'
               },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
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

            buttons: [{
                    extend: 'collection',
                    text: '<?php echo e(__("common.export")); ?>',
                    buttons: [{
                            text: '<?php echo e(__("common.pdf")); ?>',
                            action: function() {
                                var searchValue = $('#datatable-list_filter input').val();
                                window.location.href =
                                    "<?php echo e(admin_url('ptw/export/hira_pdf')); ?>?search=" + searchValue;
                            }
                        },
                        {
                            text: '<?php echo e(__("common.excel")); ?>',
                            action: function() {
                                var searchValue = $('#datatable-list_filter input').val();
                                window.location.href =
                                    "<?php echo e(admin_url('ptw/export/hira_excel')); ?>?search=" + searchValue;
                            }
                        }
                    ]
                },
                {
                    extend: 'pageLength',
                    text: '<?php echo e(__("common.show")); ?> 10 <?php echo e(__("common.records")); ?>'
                }
            ]
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\master\hira\list.blade.php ENDPATH**/ ?>