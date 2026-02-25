<?php $__env->startSection('title', 'User Permission'); ?>
<?php $__env->startSection('pageurl', admin_url('administration/permission/list')); ?>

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
                        <li class="breadcrumb-item" aria-current="page">Administration</li>
                        <li class="breadcrumb-item active" aria-current="page">Users</li>
                        <li class="breadcrumb-item active" aria-current="page">Permission</li>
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
                                    <h5 class="card-title">User Permission</h5>
                                </div>
                                <div class="ms-auto">
                                </div>
                            </div>
                        </div>

                        <hr />

                        <form id="userpermission" action="<?php echo e(admin_url('administration/permission/update')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="col-md-4 form-input">
                                        <select name="role" id="role" class="form-control select2" required>
                                            <option value="">Select Role</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roleList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($role->id)); ?>"><?php echo e($role->role_name); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="table-responsive">
                                <table id="example2" class="table table-striped table-bordered datatable-list">
                                    <thead>
                                        <tr>
                                            <th>Menu</th>
                                            <th>Add</th>
                                            <th>Edit</th>
                                            <th>View</th>
                                            <th>Delete</th>
                                            <th>Export</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php echo $menuList; ?>

                                    </tbody>
                                </table>

                                <hr>

                                <div class="card-bottom">
                                    <div class="col-12 mt-2 mb-3">
                                        <button class="btn btn-primary" type="submit" data-bs-toggle="tooltip" title="Save">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script type="text/javascript">
    $(function () {
        $('#userpermission').validate({
            rules: {
                role: {
                    required: true,
                },
            },
            messages: {
                role: {
                    required: "Please select Role",
                },
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            },
        });
    });

    $('.parent').change(function () {
        var id = $(this).data('id');
        $(this).closest('tbody').find('.' + id).prop('checked', this.checked);
    });

    const childCheckboxes = document.querySelectorAll('.child');
    childCheckboxes.forEach((childCheckbox) => {
        childCheckbox.addEventListener('click', function () {
            const parentClasses = this.classList;
            console.log(parentClasses);
        });
    });

    $(document).ready(function () {
        $("#role").on("change", function () {
            $("#userpermission input[type=checkbox]").prop("checked", false);
            var id = $(this).val();
            if (id === '') return;

            $.ajax({
                url: "<?php echo e(admin_url('administration/permission/get')); ?>",
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: { id: id },
                success: function (response) {
                    if (response.status === "success" && response.userpermission) {
                        response.userpermission.forEach(function (permissionName) {
                            $(":checkbox[name='" + permissionName + "']").prop("checked", true);
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX request failed: " + error);
                }
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\master\userpermission\list.blade.php ENDPATH**/ ?>