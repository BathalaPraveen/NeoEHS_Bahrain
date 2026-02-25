<?php $__env->startSection('title', 'Edit Questions'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/question/list')); ?>
<?php $__env->startSection('content'); ?>

<style>
    .input-group {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
    }

    .input-group .input-group-text {
        display: flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        white-space: nowrap;
    }

    .input-group .form-check-input {
        margin-top: 0 !important;
        margin-right: 0 !important;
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

                        <li class="breadcrumb-item" aria-current="page">Training Management</li>
                        <li class="breadcrumb-item" aria-current="page">Master</li>
                        <li class="breadcrumb-item active" aria-current="page">Question Edit</li>
                    </ol>
                </nav>
            </div>

        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col">
                <div class="card mainCard">

                    <div class="card border-top border-0 border-4 border-primary">
                        <div class="card-body">
                            <div class="card-header">

                                <div class="d-lg-flex align-items-center gap-3">
                                    <div class="position-relative">
                                        <h5 class="card-title">Question Edit</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('trng/question/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <hr />
                            <form id="questionadd" novalidate method="POST"
                                action="<?php echo e(admin_url('trng/question/edit/submit')); ?>" autocomplete="off">
                                <input type="hidden" name="id" id="id" value="<?php echo e($AsssessmentData->id); ?>">

                                <div class="p-4 border rounded">
                                    <div class="row g-3">

                                        <?php echo csrf_field(); ?>

                                        <div class="row mt-3 ms-3">

                                            
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Type</label>
                                                    <select name="type" class="form-control select2">
                                                        <option value="">Select Type</option>
                                                        <option value="1" <?php if($AsssessmentData->type == 1): echo 'selected'; endif; ?>>Visitor</option>
                                                        <option value="2" <?php if($AsssessmentData->type == 2): echo 'selected'; endif; ?>>Employee</option>
                                                    </select>

                                                    <span class="invalid-feedback" id="type_error"></span>
                                                </div>
                                            </div>

                                            
                                            <div class="col-md-12 mt-3">
                                                <h5>Questions</h5>
                                            </div>

                                            <table class="table table-bordered">

                                                
                                                <tr>
                                                    <td colspan="4">
                                                        <div class="mb-3">

                                                            
                                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                                <label class="form-label require mb-0">Exam Question</label>

                                                                <a href="javascript:void(0)"
                                                                    class="badge bg-primary add-image"
                                                                    data-option="0"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#optimgajax">
                                                                    <i class="fa fa-plus-circle"></i> Add Image
                                                                </a>
                                                            </div>

                                                            
                                                            <input type="text"
                                                                name="question"
                                                                class="form-control"
                                                                value="<?php echo e($AsssessmentData->question); ?>">

                                                            <input type="hidden"
                                                                name="question_image"
                                                                id="question_image"
                                                                value="<?php echo e($AsssessmentData->question_path); ?>">

                                                            <div id="question_image_preview" class="mt-2">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AsssessmentData->question_path): ?>
                                                                <div class="position-relative d-inline-block">
                                                                    <img src="<?php echo e(asset($AsssessmentData->question_path)); ?>"
                                                                        class="img-thumbnail" width="120">
                                                                     <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="<?php echo e($AsssessmentData->question_path); ?>">×</span>

                                                                </div>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </div>


                                                        </div>
                                                    </td>
                                                </tr>


                                                
                                                
                                                <tr>
                                                    <td>
                                                        <div class="mb-3">
                                                            
                                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                                <label class="form-label require mb-0">Option A</label>
                                                                <a href="javascript:void(0)"
                                                                    class="badge bg-primary add-image"
                                                                    data-option="1"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#optimgajax">
                                                                    <i class="fa fa-plus-circle"></i> Add Image
                                                                </a>
                                                            </div>

                                                            
                                                            <div class="input-group">
                                                                <div class="input-group-text">
                                                                    <input type="radio"
                                                                        name="correct_answer"
                                                                        value="1"
                                                                        class="form-check-input"
                                                                        <?php if($AsssessmentData->correct_ans == 1): echo 'checked'; endif; ?>>
                                                                </div>

                                                                <input type="text"
                                                                    name="options[1]"
                                                                    class="form-control"
                                                                    value="<?php echo e($AsssessmentData->option_a); ?>">
                                                            </div>

                                                            <input type="hidden"
                                                                name="option_image[1]"
                                                                id="option_image_hidden_1"
                                                                value="<?php echo e($AsssessmentData->option_a_path); ?>">

                                                            <div id="option_image_1" class="mt-2">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AsssessmentData->option_a_path): ?>
                                                                <div class="position-relative d-inline-block">
                                                                    <img src="<?php echo e(asset($AsssessmentData->option_a_path)); ?>"
                                                                        class="img-thumbnail" width="120">
                                                                    <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="<?php echo e($AsssessmentData->option_a_path); ?>">×</span>

                                                                </div>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </div>
                                                            <span class="invalid-feedback d-block" id="option_1_error"></span>
                                                        </div>
                                                    </td>
                                                </tr>



                                                
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="form-label require mb-0">Option B</label>

                                                            <a href="javascript:void(0)"
                                                                class="badge bg-primary add-image"
                                                                data-option="2"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#optimgajax">
                                                                <i class="fa fa-plus-circle"></i> Add Image
                                                            </a>
                                                        </div>

                                                        <div class="input-group">
                                                            <div class="input-group-text">
                                                                <input type="radio"
                                                                    name="correct_answer"
                                                                    value="2"
                                                                    class="form-check-input"
                                                                    <?php if($AsssessmentData->correct_ans == 2): echo 'checked'; endif; ?>>
                                                            </div>

                                                            <input type="text"
                                                                name="options[2]"
                                                                class="form-control"
                                                                value="<?php echo e($AsssessmentData->option_b); ?>">
                                                        </div>

                                                        <input type="hidden"
                                                            name="option_image[2]"
                                                            id="option_image_hidden_2"
                                                            value="<?php echo e($AsssessmentData->option_b_path); ?>">

                                                        <div id="option_image_2" class="mt-2">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AsssessmentData->option_b_path): ?>
                                                            <div class="position-relative d-inline-block">
                                                                <img src="<?php echo e(asset($AsssessmentData->option_b_path)); ?>"
                                                                    class="img-thumbnail" width="120">
                                                                   <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="<?php echo e($AsssessmentData->option_b_path); ?>">×</span>

                                                            </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>


                                                        <span class="invalid-feedback d-block" id="option_2_error"></span>
                                                    </td>
                                                </tr>



                                                
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="form-label require mb-0">Option C</label>

                                                            <a href="javascript:void(0)"
                                                                class="badge bg-primary add-image"
                                                                data-option="3"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#optimgajax">
                                                                <i class="fa fa-plus-circle"></i> Add Image
                                                            </a>
                                                        </div>

                                                        <div class="input-group">
                                                            <div class="input-group-text">
                                                                <input type="radio"
                                                                    name="correct_answer"
                                                                    value="3"
                                                                    class="form-check-input"
                                                                    <?php if($AsssessmentData->correct_ans == 3): echo 'checked'; endif; ?>>
                                                            </div>

                                                            <input type="text"
                                                                name="options[3]"
                                                                class="form-control"
                                                                value="<?php echo e($AsssessmentData->option_c); ?>">
                                                        </div>

                                                        <input type="hidden"
                                                            name="option_image[3]"
                                                            id="option_image_hidden_3"
                                                            value="<?php echo e($AsssessmentData->option_c_path); ?>">

                                                        <div id="option_image_3" class="mt-2">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AsssessmentData->option_c_path): ?>
                                                            <div class="position-relative d-inline-block">
                                                                <img src="<?php echo e(asset($AsssessmentData->option_c_path)); ?>"
                                                                    class="img-thumbnail" width="120">
                                                                   <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="<?php echo e($AsssessmentData->option_c_path); ?>">×</span>

                                                            </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>


                                                        <span class="invalid-feedback d-block" id="option_3_error"></span>
                                                    </td>
                                                </tr>

                                                
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="form-label require mb-0">Option D</label>

                                                            <a href="javascript:void(0)"
                                                                class="badge bg-primary add-image"
                                                                data-option="4"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#optimgajax">
                                                                <i class="fa fa-plus-circle"></i> Add Image
                                                            </a>
                                                        </div>

                                                        <div class="input-group">
                                                            <div class="input-group-text">
                                                                <input type="radio"
                                                                    name="correct_answer"
                                                                    value="4"
                                                                    class="form-check-input"
                                                                    <?php if($AsssessmentData->correct_ans == 4): echo 'checked'; endif; ?>>
                                                            </div>

                                                            <input type="text"
                                                                name="options[4]"
                                                                class="form-control"
                                                                value="<?php echo e($AsssessmentData->option_d); ?>">
                                                        </div>

                                                        <input type="hidden"
                                                            name="option_image[4]"
                                                            id="option_image_hidden_4"
                                                            value="<?php echo e($AsssessmentData->option_d_path); ?>">

                                                        <div id="option_image_4" class="mt-2">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AsssessmentData->option_d_path): ?>
                                                            <div class="position-relative d-inline-block">
                                                                <img src="<?php echo e(asset($AsssessmentData->option_d_path)); ?>"
                                                                    class="img-thumbnail" width="120">
                                                                    <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="<?php echo e($AsssessmentData->option_d_path); ?>">×</span>

                                                            </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>

                                                        <span class="invalid-feedback d-block" id="option_4_error"></span>
                                                    </td>
                                                </tr>


                                            </table>
                                        </div>

                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mb-3 text-end">
                                            <hr>
                                            <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve(['class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    </div>


                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
</div>
</div>


<!-- model -->
<!-- ADD IMAGE MODAL -->
<div class="modal fade" id="optimgajax" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">

            
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Add Image</h5>
                <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            
            <div class="modal-body">

                <form id="imageUploadForm" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="row justify-content-center">

                        <div class="col-md-12 text-center">

                            <label class="mb-2 require">Image Upload</label>

                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new"
                                    data-provides="fileinput">

                                    <div class="fileinput-preview img-thumbnail mx-auto"
                                        data-trigger="fileinput"
                                        style="width:200px;height:150px;">
                                        <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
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
                                                name="image"
                                                id="opt_img"
                                                class="form-control"
                                                accept="image/png,image/jpeg,image/jpg">
                                        </span>
                                    </div>

                                    <span class="text-danger image_error"
                                        style="font-size:12px;"></span>

                                </div>
                            </div>

                        </div>
                    </div>

                    
                    <input type="hidden" name="option_id" id="option_id">

                    
                    <div class="text-center mt-4">
                        <button type="button"
                            id="upload_img"
                            class="btn btn-primary">
                            <i class="fa fa-upload"></i> Upload
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>




<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script type="text/javascript" nonce="projectcab">
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });

        $("input[type='file']").on('change', function(event) {
            var file = event.target.files[0];
            if (file) {
                if (file.type === 'image/png' || file.type === 'image/jpeg' || file.type === 'image/jpg') {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $(".fileinput-preview img").attr("src", e.target.result).show();
                        $(".fileinput-preview").show();
                    };
                    reader.readAsDataURL(file);
                } else {
                    $(this).val('');
                    Swal.fire({
                        title: "Error",
                        text: "Please upload a valid image file (PNG, JPEG, JPG).",
                        icon: "error",

                    });
                }
            }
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
            $('#questionadd .select2').val('');
            $('#questionadd .select2').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
        });
        $('#questionadd').validate({
            rules: {
                "type": {
                    required: true
                },
                "question": {
                    required: true
                },
                "options[1]": {
                    required: true
                },
                "options[2]": {
                    required: true
                },
                "options[3]": {
                    required: true
                },
                "options[4]": {
                    required: true
                },
                "correct_answer": {
                    required: true
                }
            },
            messages: {
                "type": {
                    required: "Type is Required"
                },
                "question": {
                    required: "Exam Question is Required"
                },
                "options[1]": {
                    required: "Option A is Required"
                },
                "options[2]": {
                    required: "Option B is Required"
                },
                "options[3]": {
                    required: "Option C is Required"
                },
                "options[4]": {
                    required: "Option D is Required"
                },
                "correct_answer": {
                    required: "Please select the correct answer"
                }
            },

            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid')

                if ($(element).attr('name') === 'correct_answer') {
                    $('input[name="correct_answer"]').closest('.input-group').addClass('is-invalid');
                }
            },

            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid')

                if ($(element).attr('name') === 'correct_answer') {
                    $('input[name="correct_answer"]').closest('.input-group').removeClass('is-invalid');
                }
            },

            errorPlacement: function(error, element) {
                if (element.hasClass('select2')) {
                    error.insertAfter(element.next('.select2-container'));
                    error.addClass('invalid-feedback');
                } else if (element.attr('name') && element.attr('name').startsWith('options[')) {
                    error.insertAfter(element.closest('.input-group'));
                    error.addClass('invalid-feedback d-block');
                } else if (element.attr('name') === 'correct_answer') {
                    error.insertAfter(element.closest('td').find('.input-group').last());
                    error.addClass('invalid-feedback d-block');
                } else {
                    error.insertAfter(element);
                    error.addClass('invalid-feedback');
                }
            },

            errorElement: 'div',
            errorClass: 'invalid-feedback',

            submitHandler: function(form) {
                swal({
                    title: "Please wait..",
                    imageUrl: loadingImg,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
                form.submit();
            }
        });

    });

    $(document).on('click', '.add-image', function() {
        let optionId = $(this).data('option');
        $('#option_id').val(optionId);
    });

    $('#upload_img').on('click', function() {

        let formData = new FormData($('#imageUploadForm')[0]);
        let optionId = $('#option_id').val();

        $.ajax({
            url: "<?php echo e(admin_url('trng/question/upload')); ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function(res) {

                let imgHtml = `
                <div class="position-relative d-inline-block">
                    <img src="${res.url}" class="img-thumbnail" width="120">
                    <span class="badge bg-danger del_img"
                          style=" display:none;cursor:pointer;position:absolute;top:0;right:0;"
                          data-option="${optionId}" data-path="${res.path}">
                        ×
                    </span>
                </div>
            `;

                // QUESTION IMAGE
                if (optionId == 0) {
                    $('#question_image').val(res.path); // ✅ STORE PATH
                    $('#question_image_preview').html(imgHtml); // preview
                }
                // OPTION IMAGE
                else {
                    $(`#option_image_hidden_${optionId}`).val(res.path); // ✅ STORE PATH
                    $(`#option_image_${optionId}`).html(imgHtml);
                }

                $('#optimgajax').modal('hide');
                $('#imageUploadForm')[0].reset();
            }
        });
    });

    $(document).on('click', '.del_img', function() {

        let optionId = $(this).data('option');
        let path = $(this).data('path');

        if (!path) {
            Swal.fire('Error', 'Image path not found', 'error');
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: 'This image will be permanently deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {

            if (!result.isConfirmed) return;

            $.ajax({
                url: "<?php echo e(admin_url('trng/question/image/delete')); ?>",
                type: "POST",
                data: {
                    _token: "<?php echo e(csrf_token()); ?>",
                    path: path
                },
                success: function(res) {

                    if (res.status) {

                        if (optionId == 0) {
                            $('#question_image').val('');
                            $('#question_image_preview').html('');
                        } else {
                            $(`#option_image_hidden_${optionId}`).val('');
                            $(`#option_image_${optionId}`).html('');
                        }

                        Swal.fire(
                            'Deleted!',
                            'Image has been removed.',
                            'success'
                        );
                    } else {
                        Swal.fire('Error', 'Unable to delete image', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Server error occurred', 'error');
                }
            });

        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\master\edit.blade.php ENDPATH**/ ?>