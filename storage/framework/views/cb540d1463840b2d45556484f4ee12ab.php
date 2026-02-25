<div class="modal-header bg-primary">
    <h5 class="modal-title text-white">Upload Assessment Image</h5>
    <button type="button"
        class="btn-close btn-close-white"
        data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

    <form id="assessmentImageForm" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        
        <input type="hidden" name="training_id" value="<?php echo e($training_id); ?>">
        <input type="hidden" name="employee_id" value="<?php echo e($employee_id); ?>">

        <div class="row justify-content-center">
            <div class="col-md-12 text-center">

                <label class="mb-2 require">Assessment Image</label>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($employeeData?->as_file_path)): ?>
                <a href="<?php echo e(asset('storage/' . $employeeData->as_file_path)); ?>" target="_blank">
                    View Assessment Image
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">

                        <div class="fileinput-preview img-thumbnail mx-auto"
                            data-trigger="fileinput"
                            style="width:200px;height:150px;">


                            <img src="<?php echo e(asset('assets/images/photo.png')); ?>">

                        </div>

                        
                        <div class="mt-3">
                            <span class="btn-file">
                                <span class="btn btn-sm btn-primary fileinput-new">
                                    Upload Image
                                </span>
                                <span class="btn btn-sm btn-warning fileinput-exists">
                                    Change
                                </span>

                                <input type="file"
                                    name="assessment_image"
                                    class="form-control"
                                    accept="image/png,image/jpeg,image/jpg">
                            </span>
                        </div>

                        <span class="text-danger image_error" style="font-size:12px;"></span>

                    </div>
                </div>

            </div>
        </div>

        
        <div class="text-center mt-4">
            <button type="button"
                id="uploadAssessmentImg"
                class="btn btn-primary">
                <i class="fa fa-upload"></i> Upload
            </button>
        </div>

    </form>
</div>
<script type="text/javascript">
    $(document).ready(function() {

        $("input[type='file']").on('change', function(event) {

            let file = event.target.files[0];

            if (file) {
                if (['image/png', 'image/jpeg', 'image/jpg'].includes(file.type)) {

                    let reader = new FileReader();
                    reader.onload = function(e) {
                        $(".fileinput-preview img").attr("src", e.target.result);
                    };
                    reader.readAsDataURL(file);

                } else {
                    $(this).val('');
                    Swal.fire("Error", "Please upload PNG / JPG / JPEG image", "error");
                }
            }
        });

        $("#assessmentImageForm").validate({
            ignore: [],
            rules: {
                assessment_image: {
                    required: true
                }
            },
            messages: {
                assessment_image: {
                    required: "Report is Required"
                }
            },
            errorPlacement: function(error, element) {
                if (element.attr("name") === "assessment_image") {
                    $(".image_error").text(error.text());
                } else {
                    error.insertAfter(element);
                }
            }
        });


        $("#uploadAssessmentImg").on('click', function(e) {
            e.preventDefault();

            if (!$("#assessmentImageForm").valid()) return;

            let formData = new FormData(document.getElementById('assessmentImageForm'));

            $.ajax({
                url: "<?php echo e(admin_url('trng/training/save_assessment_image')); ?>",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(resp) {
                    if (resp.status === true) {
                        Swal.fire({
                            title: "Success",
                            text: "Image uploaded successfully",
                            icon: "success",
                            showConfirmButton: false,
                            timer: 2000
                        });
                        $('#assessmentModal').modal('hide');
                        location.reload();
                    } else {
                        $(".image_error").text(resp.message ?? "Upload failed");
                    }
                },
                error: function(xhr) {
                    Swal.fire("Error", "Something went wrong", "error");
                    console.error(xhr.responseText);
                }
            });
        });

    });
</script><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\training\add_assessment_image.blade.php ENDPATH**/ ?>