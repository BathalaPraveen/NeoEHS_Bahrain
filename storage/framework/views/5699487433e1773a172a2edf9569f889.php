<?php
    $logo = '<img src="' . admin_url('assets/images/brand-logos/logo.svg') . '" style="width:30%;">';
?>

<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-size: 13px;
            margin: 0;
            padding: 0;
        }

        @page {
            size: A4;
            margin: 0;
        }

        .pm-certificate-container {
            page-break-inside: avoid;
            overflow: hidden;
        }

        #document-container {
            background-image: url('<?php echo e(asset('public/assets/images/Certificate-design_1.jpg')); ?>');
            width: 90%;
            height: 90%;
            background-size: cover;
            background-repeat: no-repeat;
            padding: 50px;
            margin: auto;
        }

        .pm-certificate-border {
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border: 3px solid #000;
            border-radius: 10px;
        }

        .pm-certificate-title h1 {
            font-size: 65px;
            letter-spacing: 3px;
            margin: 0;
            text-transform: uppercase;
        }

        .pm-certificate-title h4 {
            font-size: 25px;
            letter-spacing: 3px;
            margin: 0;
        }

        .pm-earned {
            font-size: 20px;
            font-family: 'auto';
            text-align: center;
            font-weight: bold;
        }

        .certificate-name,
        .certificate-date {
            border-bottom: 2px solid #000;
            display: inline-block;
            min-width: 300px;
            font-weight: bold;
            font-size: 22px;
            font-style: oblique;
            padding-bottom: 5px;
            margin-top: 10px;
        }

        .certificate-date {
            font-size: 25px;
        }

        .pm-certificate-footer img {
            width: 15%;
        }

        .pm-certificate-footer p {
            font-size: 22px;
            font-family: 'auto';
            font-weight: bold;
            text-align: center;
        }

        .pm-certificate-footer .col-lg-12 {
            font-size: 15px;
            font-family: 'auto';
            font-weight: bold;
            text-align: center;
        }

        .rounded-border {
            border: 1px solid #000;
            padding: 15px;
            border-radius: 10px;
        }

        .heading-section {
            margin-top: 20px;
            margin-bottom: 10px;
        }

    </style>
</head>

<body>
    <div id="document-container" class="container pm-certificate-container text-center">
        <div class="pm-certificate-border">
            <div class="row mb-4">
                <center>
                    <div class="col-12 text-center">
                        <img src="<?php echo e($details['logo']); ?>" alt="Company Logo" style="height: 100px;">
                    </div>
                </center>
            </div>

            <div class="row heading-section">
                <div class="col-12">
                    <center>
                        <h1 class="fw-bold">Certificate Of Training On</h1>
                    </center>
                    <div class="mt-2">
                        <center>
                            <span class="fw-bold fs-4 fst-italic"><?php echo e($details['training_category_name']); ?></span>
                        </center>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <p class="pm-earned">THIS CERTIFICATE IS PROUDLY PRESENTED TO:</p>
                    <center>
                        <div class="certificate-name mx-auto">
                            <?php echo e($details['employee_name']); ?>

                        </div>
                    </center>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <p class="pm-earned">IN RECOGNITION OF HIS/HER COMPLETION OF TRAINING ON</p>
                    <center>
                        <div class="certificate-date mx-auto">
                            <?php echo e($details['completed_date']); ?>

                        </div>
                    </center>
                </div>
            </div>

            <div class="pm-certificate-footer mt-5 pt-4 border-top border-dark">
                <div class="row justify-content-center">
                    <div class="col-12 mb-2">
                        <img src="<?php echo e(asset('storage/app/public/uploads/learning_management/images/shapes.png')); ?>" alt="Signature Shape">
                    </div>
                    <div class="col-12">
                        <p>This is a system generated certificate and does not need a signature.</p>
                    </div>
                    <div class="col-12">
                        The certificate is valid for <?php echo e($details['valid']); ?> Months from <?php echo e($details['from_date']); ?> to <?php echo e($details['to_date']); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\safety_briefing_contractor_pic\certificate_template.blade.php ENDPATH**/ ?>