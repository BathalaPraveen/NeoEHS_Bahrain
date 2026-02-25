<?php $__env->startSection('title', 'User Profile'); ?>
<?php $__env->startSection('pageurl', admin_url('profile')); ?>

<?php $__env->startPush('style'); ?>
    <style type="text/css">
        .file-pop {
            margin-top: -12rem;
            margin-left: 7rem;
            position: absolute;
            font-size: 20px;
        }

        .bootimgheight {
            width: 300px !important;
            height: 300px !important;
            /* margin-top: 30px; */
        }

        #previewImg {
            display: none;
            width: 300px;
            height: 300px;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="main-content app-content">
        <div class="container-fluid">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3 mt-1">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Profile</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-lg-4">
                    <div class="card mainCard">
                        <div class="card-body ">
                            <div class="d-flex flex-column align-items-center text-center">

                                <img src="<?php echo e(url(profileImage(Auth::id()))); ?>" alt="Admin"
                                    class="rounded-circle p-1 bg-primary" width="150px" height="150px">
                                <div class="mt-3">
                                    <h4> <?php echo e(Auth::user()->name); ?> </h4>
                                    <p class="text-secondary mb-1">
                                        <?php echo e(getUserRoleName(Auth::id())); ?></p>

                                </div>
                            </div>
                            <hr class="my-4" />
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0">User Status</h6>
                                    <span class="text-secondary">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->status == 1): ?>
                                            Active
                                        <?php else: ?>
                                            In-Active
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <button class="btn btn-outline-primary" data-bs-toggle="modal" id="chpi"
                                        data-bs-target="#profileImageModal">Change Image</button>
                                    <button class="btn btn-outline-secondary" data-bs-toggle="modal" id="chpw"
                                        data-bs-target="#changePasswordLargeModal">Change Password</button>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card mainCard">
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Full Name</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input readonly type="text" class="form-control" value="<?php echo e(Auth::user()->name); ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Email</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input readonly type="text" class="form-control" value="<?php echo e(Auth::user()->email); ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Phone</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input readonly type="text" class="form-control"
                                        value="<?php echo e(Auth::user()->mobile); ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Employee ID</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input readonly type="text" class="form-control"
                                        value="<?php echo e(Auth::user()->emp_id); ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Designation</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input readonly type="text" class="form-control"
                                        value="<?php echo e(getUserdesignation(Auth::user()->designation)); ?>" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Profile Image -->
            <div class="modal fade" id="profileImageModal" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Change Profile Image</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <form id="profileupload" action="<?php echo e(admin_url('profile/image/update')); ?>" method="post"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="modal-body">
                                <div class="col-md-12">
                                    <div class="row addMorecompet1">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label ">Image Upload</label>
                                            <br>
                                            <div class="fileinput fileinput-new apprFileinput message" style="  "
                                                data-provides="fileinput">
                                                <div class="fileinput-preview thumbnail bootimgheight appbootimgheight border"
                                                    data-trigger="fileinput">
                                                    <img id="previewImg" src="#" alt="Preview"
                                                        class="img-thumbnail"
                                                        style="display:none; width: 300px; height: 300px;">

                                                </div>
                                                <p class="mini-txt ">(png, jpeg, jpg )</p>
                                                <div class="file-pop ">
                                                    <span class="text-green btn-file">
                                                        <span class="photo fileinput-new" title="Add Image">
                                                            <img class="imgupload"
                                                                src='<?php echo e(admin_url('assets/images/common/camera.png')); ?>'
                                                                style=" width: 30%; " />
                                                        </span>
                                                        <span class="fileinput-exists" title="Add Image"></span>
                                                        <input type="file" name="profile_image" class='atarfile'
                                                            accept="image/*" id="uploadImage">
                                                    </span>

                                                    <button type="button" name="re"
                                                        class="btn btn-nothing text-maroon fileinput-exists"
                                                        data-dismiss="fileinput" title="Remove Image"><i
                                                            class="fa fa-times-circle-o" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>

                        </form>


                    </div>
                </div>
            </div>


            <!-- Change Password -->
            <div class="modal fade" id="changePasswordLargeModal" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Change Password</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form id="ChangePassword" action="<?php echo e(admin_url('profile/password/update')); ?>" method="post"
                            enctype="multipart/form-data">

                            <?php echo csrf_field(); ?>
                            <div class="modal-body">

                                <div class="row mb-3">
                                    <label for="old_password" class="col-sm-3 col-form-label">Old Password</label>
                                    <div class="col-sm-9 message">

                                        <div class="input-group date form-input">
                                            <input type="password" required="" class="form-control password"
                                                placeholder="Old Password" id="old_password" name="old_password">
                                            <div class="input-group-addon input-group-text password_view">
                                                <span style="color:#0053a1" class="fa fa-eye"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3 ">
                                    <label for="password" class="col-sm-3 col-form-label">New Password</label>
                                    <div class="col-sm-9 message">

                                        <div class="input-group date form-input">
                                            <input type="password" required="" class="form-control password"
                                                id="password" placeholder="New Password" name="password">
                                            <div class="input-group-addon input-group-text password_view">
                                                <span style="color:#0053a1" class="fa fa-eye"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="confirm_password" class="col-sm-3 col-form-label">Confirm Password</label>
                                    <div class="col-sm-9 message">
                                        <div class="input-group date form-input">
                                            <input type="password" required="" class="form-control password"
                                                placeholder="Confirm Password" id="confirm_password"
                                                name="confirm_password">
                                            <div class="input-group-addon input-group-text password_view">
                                                <span style="color:#0053a1" class="fa fa-eye"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="Submit" class="btn btn-primary">Update Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->
    </div>


    <?php $__env->startPush('script'); ?>
        <script type="text/javascript">
            $('.password_view').on('click', function() {
                var passInput = $(this).prev('.password');
                var eyeIcon = $(this).find('span.fa');

                if (passInput.attr('type') === 'password') {
                    passInput.attr('type', 'text');
                    eyeIcon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passInput.attr('type', 'password');
                    eyeIcon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            document.getElementById("uploadImage").addEventListener("change", function(event) {
                var file = event.target.files[0];
                var preview = document.getElementById("previewImg");
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function() {
                        preview.src = reader.result;
                        preview.style.display = "block";
                        $('.imgupload').hide();
                    };
                    reader.readAsDataURL(file);
                }
            });

            $('#profileImageModal').on('hidden.bs.modal', function() {
                $('#profileupload')[0].reset();
                $('#previewImg').hide();
                $('.imgupload').show();
            });



            $(function() {

                $.validator.addMethod("passwordPolicy", function(value, element) {
                        return /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]).{8,}$/
                            .test(value);
                    },
                    "Password must contain a minimum of 8 alphanumeric characters with a combination of uppercase, lowercase, number and symbol."
                );

                $('#chpi').click(function() {
                    // Reset the form content before displaying the modal
                    $('#profileupload')[0].reset();
                    $('#profileupload').validate().resetForm();
                });

                $('#chpw').click(function() {
                    // Reset the form content before displaying the modal
                    $('#ChangePassword')[0].reset();
                    $('#ChangePassword').validate().resetForm();
                });

                $('#ChangePassword').validate({
                    rules: {
                        old_password: {
                            required: true,
                        },
                        password: {
                            required: true,
                            passwordPolicy: true
                        },
                        confirm_password: {
                            required: true,
                            equalTo: "#password",
                            passwordPolicy: true
                        },
                    },
                    messages: {
                        old_password: {
                            required: "Please Enter Old-Password",
                        },
                        password: {
                            required: "Please Enter Password",

                        },
                        confirm_password: {
                            required: "Please Enter Confirm-Password",
                            equalTo: "Password and confirm password Mismatch",

                        },
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.message').append(error);
                    },
                    highlight: function(element, errorClass, validClass) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element, errorClass, validClass) {
                        $(element).removeClass('is-invalid');
                    },
                });


                $('#profileupload').validate({
                    rules: {
                        profile_image: {
                            required: true,
                        },

                    },
                    messages: {
                        profile_image: {
                            required: "Please upload image",
                        },

                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.message').append(error);
                    },
                    highlight: function(element, errorClass, validClass) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element, errorClass, validClass) {
                        $(element).removeClass('is-invalid');
                    },
                });



            });
        </script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\user_profile.blade.php ENDPATH**/ ?>