<?php
    $logo = '<img src="' . url('public/assets/images/common/Logo.png') . '" style="width:150px;">';
?>

<html>
<head>
    <title>QR Code Display</title>
</head>

<body style="font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9;">

    <div style="max-width: 600px; margin: auto; background: #fff; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center;">

        <div style="margin-bottom: 20px;">
            <?php echo $logo; ?>

        </div>

        <h2 style="color: #333;">Completed The Training</h2>
        <p style="color: #666; font-size: 14px;">
            Please scan it with your mobile device to download and get your certificate.
        </p>

        <div class="qr-code-container" style="margin-top: 30px;">
            <img src="<?php echo e($details['qr_code']); ?>" width="150" height="150" alt="QR Code" />
        </div>

    </div>

</body>
</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\safety_briefing_contractor_pic\email\certificate.blade.php ENDPATH**/ ?>