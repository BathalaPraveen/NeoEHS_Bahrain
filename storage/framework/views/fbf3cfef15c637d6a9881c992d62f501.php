<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="NeoEHS" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'NeoHealth')); ?></title>
    <link rel="shortcut icon" href="<?php echo e(asset('assets/admin/images/brand-logos/favicon1.png')); ?>">

    <!-- *************
   ************ CSS Files *************
  ************* -->

    <!-- Plugins CSS -->
    <link href="<?php echo e(url('/assets/login/plugins/simplebar/css/simplebar.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(url('/assets/login/plugins/perfect-scrollbar/css/perfect-scrollbar.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(url('/assets/login/plugins/metismenu/css/metisMenu.min.css')); ?>" rel="stylesheet" />

    <!-- Loader CSS -->
    <link href="<?php echo e(url('/assets/login/css/pace.min.css')); ?>" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="<?php echo e(url('/assets/login/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(url('/assets/login/css/bootstrap-extended.css')); ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
    <link href="<?php echo e(url('/assets/login/css/app.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(url('/assets/login/css/icons.css')); ?>" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="<?php echo e(url('/assets/login/plugins/fontawesome/css/all.min.css')); ?>" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('assets/plugins/select2/css/select2.min.css')); ?>">


    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/icon-fonts/RemixIcons/fonts/remixicon.css')); ?>">
    
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            overflow-x: hidden;
        }

        .leftimage {
            width: 100%;
            height: 90vh;
            display: block;
            margin: auto;
            border-radius: 40px;
            object-fit: cover;
        }

        .button-submit {
            height: 54px;
            padding-left: 30px;
            padding-right: 30px;
            background-color: #262b66;
            color: white;
        }

        .footercontent {
            position: absolute;
            bottom: 0;
        }

        .login-btn {
            background-color: rgb(24, 69, 169);
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            transition: background-color 0.3s ease-in-out;
        }


        /* Placeholder background color for various browsers */
        /* ::placeholder {
            background-color: #cccccc;
        } */

        /* Responsive adjustments */
        @media only screen and (max-width: 600px) {
            .leftimage {
                display: none;
            }

            form {
                padding: 15px;

            }

            .card {
                padding: 30px !important;

            }
        }

        @media only screen and (min-width: 990px) {

            .template {
                margin-left: -15%;
            }
        }

        @media only screen and (min-width: 764px) and (max-width: 990px) {
            .template {
                margin-left: 4%;
            }
        }

        @media only screen and (min-width: 600px) and (max-width: 900px) {
            .leftimage {
                display: none;
            }

            form {
                padding: 15px;
            }

            .card {
                padding: 30px !important;
            }

            #formside {
                width: 100% !important;
            }
        }

        @media only screen and (min-width: 900px) {
            .card {
                padding: 50px 100px;
            }
        }

        @media only screen and (min-width: 768px) and (max-width:1440px) {
            .slide {
                height: 100vh !important;
            }

            .leftimage {
                height: 80vh !important;
            }
        }

        @media only screen and (min-width: 1024px) and (max-width:1440px) {
            .slide {
                height: 100vh !important;
            }

            .leftimage {
                height: 90vh !important;
            }
        }

        @media only screen and (min-width: 1008px) and (max-width: 1380px) {
            .leftimage {
                height: 70%;
            }

            .template {
                margin-left: -20%;
            }
        }


        .leftimage {
            max-height: 100%;
            object-fit: cover;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .wrapper {
            height: 100vh;
            overflow: hidden;
        }

        .carousel-control-prev,
        .carousel-control-next {
            top: 5%;
            z-index: 1;
            margin-right: 75px;
            margin-left: 5px;
        }

        .template {
            background-color: #fff;
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <div class="row h-100 m-0">
            <div class="col-lg-7 d-none  d-lg-block  position-relative" style="background: #f7f9fb; z-index: 1;">
                <div class="h-100 d-flex align-items-center justify-content-center">
                    <?php $slider_imgs = getAllLoginSliderImg(); ?>

                    <div id="carouselExampleInterval" class="carousel slide w-100 position-relative pt-4 ms-5 mt-1"
                        data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $slider_imgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="carousel-item <?php echo e($key == 0 ? 'active' : ''); ?>" data-bs-interval="5000">
                                    <img src="<?php echo e(asset('/' . $img->file_path)); ?>" class="d-block w-100 leftimage"
                                        alt="Slider Image">
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-pill" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>

                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-pill" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-12 z-5 d-flex align-items-center justify-content-center p-0 mb-2">
                <div class="row w-100 m-0">
                    <div class="col-12 col-md-11 p-4 shadow template" style="border-radius: 40px; z-index: 5;">
                        <div class="text-center">
                            <img src="<?php echo e(asset('/assets/admin/images/brand-logos/logo.svg')); ?>" alt="logo"
                                class="logo" style="margin: 10px 0 20px; width: 250px;">
                        </div>

                        <?php echo $__env->yieldContent('content'); ?>

                        <div class="row mt-3" style="font-size:10px;">
                            <div class="col-6">
                                <p>
                                    <img src="<?php echo e(url('/assets/images/login-images/logo-img.png')); ?>"
                                        style="width: 50px">
                                    Powered By NeoEHS
                                </p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="copy right">&copy; <?php echo e(date('Y')); ?> Reserved.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Plugins JS -->
    
    <script src="<?php echo e(asset('assets/plugins/jquery/jquery.min.js')); ?>"></script>

    
    <!-- Bootstrap JS -->
    <script src="<?php echo e(url('/assets/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(url('/assets/login/plugins/simplebar/js/simplebar.min.js')); ?>"></script>
    <script src="<?php echo e(url('/assets/login/plugins/metismenu/js/metisMenu.min.js')); ?>"></script>

    <script src="<?php echo e(url('/assets/login/plugins/sweetalert2/js/sweetalert2.all.min.js')); ?>"></script>
    <script src="<?php echo e(url('/assets/login/plugins/jqueryvalidation/jquery.validate.min.js')); ?>"></script>

    <script src="<?php echo e(url('assets/plugins/select2/js/select2.min.js')); ?>"></script>

    <script type="text/javascript" nonce="ardhasscript">
        $(document).ready(function() {
            $("#show_hide_password a").on('click', function(event) {
                event.preventDefault();
                var inputType = $('#show_hide_password input').attr("type");
                if (inputType === "text") {
                    $('#show_hide_password input').attr('type', 'password');
                } else {
                    $('#show_hide_password input').attr('type', 'text');
                }
            });
        });

        var toastMixin = Swal.mixin({
            toast: true,
            icon: 'success',
            title: 'General Title',
            animation: true,
            position: 'top-right',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        <?php if($message = Session::get('success')): ?>
            toastMixin.fire({
                icon: 'success',
                animation: true,
                title: '<?php echo e($message); ?>'
            });
        <?php endif; ?>

        <?php if($message = Session::get('error')): ?>
            toastMixin.fire({
                icon: 'error',
                animation: true,
                title: '<?php echo e($message); ?>',
            });
        <?php endif; ?>
    </script>

    <?php echo $__env->yieldPushContent('script'); ?>
</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\layouts\login.blade.php ENDPATH**/ ?>