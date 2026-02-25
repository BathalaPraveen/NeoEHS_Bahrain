<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #eeeeee;
        }

        .content {
            padding: 20px 0;
            line-height: 1.6;
        }

        .content h2 {
            color: #333333;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .content p {
            color: #555555;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eeeeee;
            font-size: 12px;
            color: #aaaaaa;
        }

        .success-button {
            background-color: #28a745;
            color: white;
            cursor: pointer;
            padding: 10px 15px;
            text-decoration: none;
            display: inline-block;
            border-radius: 5px;
            font-size: 16px;
        }

        .success-button:hover {
            background-color: #218838;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="email-container">

        <div class="content">
            <div class="header">
                <img src="<?php echo e($message->embed('public/assets/images/neoehs.png')); ?>" alt="NEO EHS Logo"
                    style="max-width: 200px;" />
            </div>

            <h2>OTP Verification Code</h2>

            <p>Dear <strong><?php echo e($details['contact_details']); ?></strong>,</p>

            <p>We have received a request to verify your account. Please use the OTP below to proceed:</p>

            <h3 style="text-align: center; font-size: 28px; color: #333333; font-weight: bold;">
                <?php echo e($details['otp']); ?>

            </h3>

            <p>This OTP is valid until: <strong><?php echo e(\Carbon\Carbon::parse($details['expires_at'])->format('d M Y, h:i A')); ?></strong>.</p>

            <p>If you did not request this OTP, please ignore this email or contact us for assistance.</p>


            <p>Thank you for using our services. Stay secure!</p>

            <div class="footer">
                <p>&copy; <?php echo e(date('Y')); ?> NEOEHS. All rights reserved.</p>
            </div>
        </div>

    </div>
</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\emails\otpverify.blade.php ENDPATH**/ ?>