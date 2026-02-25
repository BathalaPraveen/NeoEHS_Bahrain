<?php $__env->startSection('title', 'Safety Equipment Stock List'); ?>
<?php $__env->startSection('pageurl', admin_url('safety/ppe/stock')); ?>
<?php $__env->startSection('content'); ?>

<div class="main-content app-content">
    <div class="container-fluid">

        
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Safety /PPE Equipments</li>
                    <li class="breadcrumb-item" aria-current="page">Safety Equipment Stock List</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">

                    
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <h5 class="card-title">Safety Equipment Stock List</h5>
                            <div class="ms-auto">
                                <?php if (isset($component)) { $__componentOriginal5a54bbd74bc33de364555fd11507ba2d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a54bbd74bc33de364555fd11507ba2d = $attributes; } ?>
<?php $component = App\View\Components\ButtonFilter::resolve(['dataId' => '','class' => 'search','href' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(CheckUserPermission('view')): ?>
                                    <?php if (isset($component)) { $__componentOriginal333950d2237fd2ec8d54e49ef48d5424 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal333950d2237fd2ec8d54e49ef48d5424 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button-view','data' => ['dataId' => '','class' => 'btn btn-success','href' => ''.e(admin_url('safety/ppe/equip_list')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-view'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dataId' => '','class' => 'btn btn-success','href' => ''.e(admin_url('safety/ppe/equip_list')).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                        View Stock
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal333950d2237fd2ec8d54e49ef48d5424)): ?>
<?php $attributes = $__attributesOriginal333950d2237fd2ec8d54e49ef48d5424; ?>
<?php unset($__attributesOriginal333950d2237fd2ec8d54e49ef48d5424); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal333950d2237fd2ec8d54e49ef48d5424)): ?>
<?php $component = $__componentOriginal333950d2237fd2ec8d54e49ef48d5424; ?>
<?php unset($__componentOriginal333950d2237fd2ec8d54e49ef48d5424); ?>
<?php endif; ?>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(CheckUserPermission('add')): ?>
                                    <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['dataId' => '','class' => '','href' => ''.e(admin_url('safety/ppe/stock/add')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-add'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonAdd::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </div>
                        </div>
                    </div>
                    <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit" value="<?php echo e($unit); ?>">
                    <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc" value="<?php echo e($location); ?>">
                    <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp" value="<?php echo e($company); ?>">
                    <input type="hidden" class="" name="dashboard_dept" id="dashboard_dept" value="<?php echo e($department); ?>">
                    <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date" value="<?php echo e($start_date); ?>">
                    <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date" value="<?php echo e($end_date); ?>">
                    <input type="hidden" class="" name="dashboard_month" id="dashboard_month" value="<?php echo e($month); ?>">


                    <div class="card-body">

                        
                        <div id="search" class="collapse">
                            <form id="formsearch">
                                <div class="row">

                                    <div class="col-md-3 form-input">
                                        <label class="form-label"><?php echo e(__('common.company_name')); ?></label>
                                        <select id="cont_company" class="form-control select2">
                                            <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($company->id)); ?>">
                                                    <?php echo e($company->company_name); ?>

                                                </option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-3 form-input">
                                        <label class="form-label"><?php echo e(__('common.loc_name')); ?></label>
                                        <select id="cont_location" class="form-control select2">
                                            <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 form-input">
                                        <label class="form-label"><?php echo e(__('common.unit_name')); ?></label>
                                        <select id="cont_unit" class="form-control select2">
                                            <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 form-input">
                                        <label class="form-label"><?php echo e(__('common.dept_name')); ?></label>
                                        <select id="cont_dept" class="form-control select2">
                                            <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mt-2 form-input">
                                            <div class="form-group form-input">
                                                <label class="form-label">Supplier</label>
                                                <select name="supplier_data" id="supplier_data"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">Select Supplier</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e($sup->id); ?>">
                                                            <?php echo e($sup->company_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>
                                        </div>

                                    <div class="col-md-3 mt-2 form-input">
                                        <label class="form-label"><?php echo e(__('common.start_date')); ?></label>
                                        <input type="text" id="start_date" class="form-control start_date">
                                    </div>

                                    <div class="col-md-3 mt-2 form-input">
                                        <label class="form-label"><?php echo e(__('common.end_date')); ?></label>
                                        <input type="text" id="end_date" class="form-control end_date">
                                    </div>

                                    <div class="col-md-4 mt-3 d-flex gap-2">
                                        <?php if (isset($component)) { $__componentOriginal1b2f996b78493ff47c09ad9b5b813180 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b2f996b78493ff47c09ad9b5b813180 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSearch::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSearch::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b2f996b78493ff47c09ad9b5b813180)): ?>
<?php $attributes = $__attributesOriginal1b2f996b78493ff47c09ad9b5b813180; ?>
<?php unset($__attributesOriginal1b2f996b78493ff47c09ad9b5b813180); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b2f996b78493ff47c09ad9b5b813180)): ?>
<?php $component = $__componentOriginal1b2f996b78493ff47c09ad9b5b813180; ?>
<?php unset($__componentOriginal1b2f996b78493ff47c09ad9b5b813180); ?>
<?php endif; ?>
                                        <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    </div>

                                </div>
                            </form>
                            <hr>
                        </div>

                        
                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th><?php echo e(__('common.sno')); ?></th>
                                        <th>Supplier ID</th>
                                        <th><?php echo e(__('common.company_name')); ?></th>
                                        <th><?php echo e(__('common.loc_name')); ?></th>
                                        <th><?php echo e(__('common.unit_name')); ?></th>
                                        <th><?php echo e(__('common.dept_name')); ?></th>
                                        <th>Supplier Name</th>
                                        <th><?php echo e(__('common.email')); ?></th>
                                        <th>Phone Number</th>
                                        <th><?php echo e(__('common.created_date')); ?></th>
                                        <th><?php echo e(__('common.action')); ?></th>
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
                    url: "<?php echo e(admin_url('safety/ppe/stock')); ?>",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.cont_company = $('#cont_company').val();
                        d.cont_location = $('#cont_location').val();
                        d.cont_unit = $('#cont_unit').val();
                        d.cont_dept = $('#cont_dept').val();
                        d.supplier_data = $('#supplier_data').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_dept = $('#dashboard_dept').val();
                        d.dashboard_start_date = $('#dashboard_start_date').val();
                        d.dashboard_end_date = $('#dashboard_end_date').val();
                        d.dashboard_month = $('#dashboard_month').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'supplier_un_id',
                        name: 'supplier_un_id',
                    },
                    {
                        data: 'mas_company_name',
                        name: 'mas_company_name',
                    },
                    {
                        data: 'location_name',
                        name: 'location_name',
                    },
                    {
                        data: 'unit_name',
                        name: 'unit_name',
                    },
                    {
                        data: 'department_name',
                        name: 'department_name',
                    },
                    {
                        data: 'company_name',
                        name: 'company_name',
                    },
                    {
                        data: 'email_id',
                        name: 'email_id',
                    },
                    {
                        data: 'phone_number',
                        name: 'phone_number',
                    },
                    {
                        data: 'created_date',
                        name: 'created_date',
                    },
                    {
                        data: 'action',
                        name: 'action',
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
                                    var cont_company = $('#cont_company').val();
                                    var cont_unit = $('#cont_unit').val();
                                    var cont_dept = $('#cont_dept').val();
                                    var cont_location = $('#cont_location').val();
                                    var supplier_data = $('#supplier_data').val();
                                    var start_date = $('#start_date').val();
                                    var end_date = $('#end_date').val();
                                    var dashboard_comp = $('#dashboard_comp').val();
                                    var dashboard_unit = $('#dashboard_unit').val();
                                    var dashboard_dept = $('#dashboard_dept').val();
                                    var dashboard_loc = $('#dashboard_loc').val();
                                    var dashboard_month = $('#dashboard_month').val();
                                    var dashboard_start_date = $('#dashboard_start_date').val();
                                    var dashboard_end_date = $('#dashboard_end_date').val();

                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('safety/ppe/stock/export/pdf')); ?>" +
                                        '?search=' + encodeURIComponent(searchValue) +
                                        '&cont_company=' + encodeURIComponent(cont_company) +
                                        '&cont_location=' + encodeURIComponent(cont_location) +
                                        '&cont_unit=' + encodeURIComponent(cont_unit) +
                                        '&cont_dept=' + encodeURIComponent(cont_dept) +
                                        '&supplier_data=' + encodeURIComponent(supplier_data) +
                                        '&start_date=' + encodeURIComponent(start_date) +
                                        '&dashboard_comp=' + encodeURIComponent(dashboard_comp) +
                                        '&dashboard_unit=' + encodeURIComponent(dashboard_unit) +
                                        '&dashboard_dept=' + encodeURIComponent(dashboard_dept) +
                                        '&dashboard_loc=' + encodeURIComponent(dashboard_loc) +
                                        '&dashboard_month=' + encodeURIComponent(dashboard_month) +
                                        '&dashboard_start_date=' + encodeURIComponent(dashboard_start_date) +
                                        '&dashboard_end_date=' + encodeURIComponent(dashboard_end_date) +
                                        '&end_date=' + encodeURIComponent(end_date);
                                }
                            },
                            {
                                extend: 'excel',
                                text: '<?php echo e(__('common.excel')); ?>',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    var cont_company = $('#cont_company').val();
                                    var cont_unit = $('#cont_unit').val();
                                    var cont_dept = $('#cont_dept').val();
                                    var cont_location = $('#cont_location').val();
                                    var supplier_data = $('#supplier_data').val();
                                    var start_date = $('#start_date').val();
                                    var end_date = $('#end_date').val();
                                    var dashboard_comp = $('#dashboard_comp').val();
                                    var dashboard_unit = $('#dashboard_unit').val();
                                    var dashboard_dept = $('#dashboard_dept').val();
                                    var dashboard_loc = $('#dashboard_loc').val();
                                    var dashboard_month = $('#dashboard_month').val();
                                    var dashboard_start_date = $('#dashboard_start_date').val();
                                    var dashboard_end_date = $('#dashboard_end_date').val();

                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('safety/ppe/stock/export/excel')); ?>" +
                                        '?search=' + encodeURIComponent(searchValue) +
                                        '&cont_company=' + encodeURIComponent(cont_company) +
                                        '&cont_location=' + encodeURIComponent(cont_location) +
                                        '&cont_unit=' + encodeURIComponent(cont_unit) +
                                        '&cont_dept=' + encodeURIComponent(cont_dept) +
                                        '&supplier_data=' + encodeURIComponent(supplier_data) +
                                        '&start_date=' + encodeURIComponent(start_date) +
                                        '&dashboard_comp=' + encodeURIComponent(dashboard_comp) +
                                        '&dashboard_unit=' + encodeURIComponent(dashboard_unit) +
                                        '&dashboard_dept=' + encodeURIComponent(dashboard_dept) +
                                        '&dashboard_loc=' + encodeURIComponent(dashboard_loc) +
                                        '&dashboard_month=' + encodeURIComponent(dashboard_month) +
                                        '&dashboard_start_date=' + encodeURIComponent(dashboard_start_date) +
                                        '&dashboard_end_date=' + encodeURIComponent(dashboard_end_date) +
                                        '&end_date=' + encodeURIComponent(end_date);
                                }
                            }
                        ]
                    },
                    {
                        "extend": 'pageLength',
                        "text": '<?php echo e(__('common.show')); ?> 10 <?php echo e(__('common.records')); ?>'
                    }
                ]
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
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\safety\stock\list.blade.php ENDPATH**/ ?>