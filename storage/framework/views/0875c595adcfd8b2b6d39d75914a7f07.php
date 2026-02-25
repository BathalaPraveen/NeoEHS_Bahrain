<?php $__env->startSection('title', 'Add Questions'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/question/list')); ?>
<?php $__env->startSection('content'); ?>





    

<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script type="text/javascript" nonce="projectcab">
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
    });
    $(function() {
        $.validator.addMethod(
            "pattern",
            function(value, element, regex) {
                if (this.optional(element)) {
                    return true;
                }
                return regex.test(value);
            },
            "Invalid format"
        );
        $(document).on('click', '#resetform', function() {
            $('#locationadd .select2').val('');
            $('#locationadd .select2').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
        });
        $('#locationadd').validate({
            rules: {
                company_id: {
                    required: true,
                },
                location_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                    remote: {
                        url: "<?php echo e(admin_url('location/unique')); ?>",
                        type: 'post',
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            location_name: function() {
                                return $('#location_name').val();
                            },
                            company_id: function() {
                                return $('#company_id').val();
                            },
                        }
                    }
                },

            },
            messages: {
                company_id: {
                    required: "<?php echo e(__('Company Name is Required')); ?>",
                },
                location_name: {
                    required: "<?php echo e(__('Location Name is Required')); ?>",
                    minlength: "<?php echo e(__('common.validate_min_length')); ?>",
                    maxlength: "Maximum Characters should not exceed 20",
                    pattern: "The first three characters must be alphanumeric.",
                    remote: "<?php echo e(__('Location Name should be unique')); ?>"
                },

            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                form.submit();

            },
            invalidHandler: function(event, validator) {
                var errors = validator.numberOfInvalids();
                validator.errorList.forEach(function(error) {});
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\master\add_img.blade.php ENDPATH**/ ?>