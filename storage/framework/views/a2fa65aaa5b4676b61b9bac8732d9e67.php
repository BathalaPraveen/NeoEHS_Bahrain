<?php $__env->startSection('title', 'Type Of Compliance'); ?>
<?php $__env->startSection('pageurl', admin_url('legal/master')); ?>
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
                            <li class="breadcrumb-item active" aria-current="page">Legal Compliance Type</li>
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
                                            <h5 class="card-title">Types of Legal Compliance</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(CheckUserPermission('add')): ?>
                                                <button class=" add popupwindow btn custom-add-btn" data-bs-toggle="modal"
                                                    data-bs-target="#add"><?php echo e(__('common.add')); ?></button>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                                                <th>Type of Legal Compliance</th>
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
    <div class="modal fade" id="add" tabindex="-1" aria-labelledby="addLabel" aria-hidden="true">
        <div class="modal-dialog bg-transparent">
            <div class="modal-content bg-white">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="addLabel">Add Type of Legal Compliance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(admin_url('legal/add/submit')); ?>" method="POST" id="typeof_compliance">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <div class="form-group form-input mb-2">
                                <label class="form-label require">Type of Legal Compliance</label>
                                <input type="text" name="type_com" id="type_com" class="form-control"
                                    placeholder="Enter Type Of Legal Compliance">
                            </div>
                        </div>
                        <div class="submit-button" style="text-align: right;">
                            <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-white">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="addLabel">Edit Type of Legal Compliance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(admin_url('legal/master/update')); ?>" method="POST" id="edit_typeof_compliance">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="haz_type_auto_id" id="edit_id">
                        <div class="mb-2">
                            <label class="form-label require">Type of Legal Compliance</label>
                            <input type="text" name="edit_type_com" id="edit_type_com" class="form-control">
                        </div>
                        <div class="submit-button" style="text-align: right;">
                            <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    </form>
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
                    url: "<?php echo e(admin_url('legal/master')); ?>",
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
                        data: 'haz_type_name',
                        name: 'haz_type_name',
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
                                    console.log(searchValue);
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('legal/master/export/pdf')); ?>" +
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
                                        "<?php echo e(admin_url('legal/master/export/excel')); ?>" +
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
        });
        $(document).ready(function() {
            function validateForms(formId) {
                $(formId).validate({
                    rules: {
                        type_com: {
                            required: true,
                            minlength: 3,
                            maxlength: 100,
                            pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                        },
                        edit_type_com: {
                            required: true,
                            minlength: 3,
                            maxlength: 100,
                            pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                        },
                    },
                    messages: {
                        type_com: {
                            required: "Type of Legal Compliance is required",
                            minlength: "Minimum 3 characters required",
                            maxlength: "Maximum 100 characters allowed",
                            pattern: "The first three characters must be alphanumeric.",
                        },
                        edit_type_com: {
                            required: "Type of Legal Compliance is required",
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
            validateForms("#typeof_compliance");
            validateForms("#edit_typeof_compliance");
        });
        $(document).on("click", ".edit-btn", function() {
            let id = $(this).data("id");
            $.ajax({
                url: "<?php echo e(admin_url('legal/master/edit')); ?>/" + id,
                type: "GET",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $("#edit_id").val(response.encrypted_id);
                        $("#edit_type_com").val(response.data.haz_type_name);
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

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\legal_compliance\master\list.blade.php ENDPATH**/ ?>