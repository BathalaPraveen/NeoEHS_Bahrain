<?php $__env->startSection('title', 'Category'); ?>
<?php $__env->startSection('pageurl', admin_url('inspection_category/list')); ?>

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
                    <li class="breadcrumb-item">Inspection Management</li>
                    <li class="breadcrumb-item">Master</li>
                    <li class="breadcrumb-item active">Category List</li>
                </ol>
            </nav>
        </div>
        <!-- /Breadcrumb -->

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">
                    <div class="card-body">

                        <!-- Header -->
                        <div class="card-header">
                            <div class="d-lg-flex align-items-center gap-3">
                                <h5 class="card-title mb-0">Category List</h5>
                                <div class="ms-auto">
                                    <button class="btn custom-add-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#add">
                                        <?php echo e(__('common.add')); ?>

                                    </button>
                                </div>
                            </div>
                        </div>
                        <hr />

                        <!-- Table -->
                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th><?php echo e(__('common.sno')); ?></th>
                                        <th>Category</th>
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

<!-- ADD MODAL -->
<div class="modal fade" id="add" tabindex="-1">
    <div class="modal-dialog bg-transparent">
        <div class="modal-content bg-white">
            <div class="modal-header bg-primary">
                <h5 class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="<?php echo e(admin_url('inspection_category/add/submit')); ?>"
                      method="POST"
                      id="inspection_category"
                      enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label require">Category</label>
                        <input type="text" name="insp_cat" class="form-control"
                               placeholder="Enter Category Name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image Upload</label>
                        <input type="file" name="category_image"
                               accept="image/*" class="form-control">
                    </div>

                    <div class="text-end">
                        <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <!-- <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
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
<?php endif; ?> -->
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-white">
            <div class="modal-header bg-primary">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="<?php echo e(admin_url('inspection_category/update')); ?>"
                      method="POST"
                      id="edit_inspection_category"
                      enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <input type="hidden" name="category_id" id="edit_id">

                    <div class="mb-3">
                        <label class="form-label require">Category</label>
                        <input type="text"
                               name="insp_cat"
                               id="edit_insp_cat"
                               class="form-control">
                    </div>

                    <!-- IMAGE PREVIEW -->
                    <div class="mb-3 text-center">
                        <img id="edit_image_preview"
                             src="<?php echo e(asset('public/assets/images/photo.png')); ?>"
                             class="img-thumbnail"
                             style="max-width:200px; height:auto;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image Upload</label>
                        <input type="file"
                               name="category_image"
                               accept="image/*"
                               class="form-control">
                        <input type="hidden"
                               name="existing_image"
                               id="existing_image">
                    </div>

                    <div class="text-end">
                        <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    url: "<?php echo e(admin_url('inspection_category/list')); ?>",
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
                        data: 'category',
                        name: 'category',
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
                                        "<?php echo e(admin_url('inspection_category/export/pdf')); ?>" +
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
                                        "<?php echo e(admin_url('inspection_category/export/excel')); ?>" +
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
                var text = '<?php echo e(__('common.show ')); ?> ' + len + ' <?php echo e(__('common.records ')); ?>';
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

            $.validator.addMethod("imageRequiredIfEmpty", function(value, element, params) {
                const existingImageVal = $(params.existingInput).val();
                const fileSelected = element.files && element.files.length > 0;
                return fileSelected || existingImageVal !== "";
            }, "Please upload an image");

            jQuery.validator.addMethod("firstcharletter", function(value, element) {
                return this.optional(element) || /^[A-Za-z]/.test(value);
            }, "First character must be a letter");

            function validateForms(formId) {
                $(formId).validate({
                    rules: {
                        insp_cat: {
                            required: true,
                            minlength: 3,
                            maxlength: 100,
                            firstcharletter: true,
                            remote: {
                                url: "<?php echo e(admin_url('inspection_category/check_unique')); ?>",
                                type: "post",
                                data: {
                                    insp_cat: function() {
                                        return $(formId + " input[name='insp_cat']").val();
                                    },
                                    category_id: function() {
                                        if (formId === "#edit_inspection_category") {
                                            return $(formId + " #edit_id").val();
                                        }
                                        return null;
                                    },
                                    _token: $('meta[name="csrf-token"]').attr('content')
                                }
                            }
                        },
                    },
                    messages: {
                        insp_cat: {
                            required: "Category is required",
                            minlength: "Minimum 3 characters required",
                            maxlength: "Maximum 100 characters allowed",
                            firstcharletter: "First character must be a letter",
                            remote: "This Category already exists.",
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
            validateForms("#inspection_category");
            validateForms("#edit_inspection_category");
        });

        $(document).on("click", ".edit-btn", function() {
            let id = $(this).data("id");
            $.ajax({
                url: "<?php echo e(admin_url('inspection_category/edit')); ?>/" + id,
                type: "GET",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $("#edit_id").val(response.encrypted_id);
                        $("#edit_insp_cat").val(response.data.category);
                        $("#existing_image").val(response.data.file_path);

                        if (response.data.file_path) {
                            let fullImagePath = "<?php echo e(asset('')); ?>/" + response.data.file_path;
                            $("#edit_image_preview").attr("src", fullImagePath);
                        } else {
                            $("#edit_image_preview").attr("src",
                                "<?php echo e(asset('public/assets/images/photo.png')); ?>");
                        }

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

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\inspection_category\list.blade.php ENDPATH**/ ?>