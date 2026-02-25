<?php
    $plantLogoPath = isset($terminallogo) && !empty($terminallogo) ? public_path($terminallogo) : '';
    $start_date = !empty($editData->tr_start_date) ? \Carbon\Carbon::parse($editData->tr_start_date)->format('d-m-Y') : '-';
    $end_date   = !empty($editData->tr_end_date) ? \Carbon\Carbon::parse($editData->tr_end_date)->format('d-m-Y') : '-';
    $start_time = !empty($editData->tr_start_time) ? \Carbon\Carbon::parse($editData->tr_start_time)->format('H:i') : '-';
    $end_time   = !empty($editData->tr_end_time) ? \Carbon\Carbon::parse($editData->tr_end_time)->format('H:i') : '-';
    $sdate = $start_date . ' ' . $start_time . ' TO ' . $end_date . ' ' . $end_time;
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-size: 13px;
            margin: 0;
            font-family: 'Open Sans', sans-serif;
        }

        .pm-certificate-container {
            position: relative;
            height: 100%;
            padding: 30px;
            color: #333;
        }

        .pm-certificate-border {
            padding: 30px;
            color: #333;
            box-shadow: 0 0 5px rgba(0, 0, 0, .5);
        }

        .pm-certificate-title h1 {
            text-align: center;
            text-transform: uppercase;
            font-size: 60px;
            letter-spacing: 5px;
            margin: 0;
        }

        .pm-certificate-title h4 {
            text-align: center;
            margin: 0;
            font-weight: 500;
        }

        .pm-certificate-block {
            width: 100%;
            text-align: center;
        }

        .border-bottom {
            border-bottom: 1px solid #000000c9;
            padding-bottom: 5px;
            font-size: 20px;
            font-weight: bold;
            font-style: oblique;
        }

        #document-container {
            background-image: url("<?php echo e(public_path('assets/images/certificate/Certificate-design_1.png')); ?>");
            width: 100%;
            height: 100%;
            background-size: cover;
        }
    </style>
</head>
<body>
    <div id="document-container" class="pm-certificate-container text-center">
        <div class="pm-certificate-border">
            <div class="pm-certificate-title">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($plantLogoPath): ?>
                    <div style="text-align: center;">
                        <img src="<?php echo e($plantLogoPath); ?>" alt="Company Logo" style="width:30%; height:20%; padding:10px;" />
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <h1>Certificate</h1>
                <h4>OF</h4>
                <h4>Completion of HSE Induction</h4>
            </div>

            
            <div class="pm-certificate-block">
                <p style="font-size:20px;">THIS CERTIFICATE IS PROUDLY PRESENTED TO:</p>
                <p class="border-bottom"><?php echo e($empName->employee_name ?? '-'); ?></p>

                <p style="font-size:20px; margin-top:30px;">IN RECOGNITION OF HIS/HER COMPLETION OF INDUCTION, THE VISIT ALLOWS ACCESS FROM</p>
                <p class="border-bottom"><?php echo e($sdate); ?></p>
            </div>

            
            <div class="pm-certificate-footer" style="text-align:center; margin-top:30px;">
                <img src="<?php echo e(public_path('assets/images/certificate/shapes.png')); ?>" style="width:15%;" />
                <p style="font-size:18px; font-weight:bold; margin-top:10px;">
                    This is a system generated certificate and does not need a signature.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\induction\training_certificate.blade.php ENDPATH**/ ?>