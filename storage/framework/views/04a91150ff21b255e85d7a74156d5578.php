<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Request</title>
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

        .buttons {
            text-align: center;
            margin-top: 20px;
        }

        .success-button,
        .danger-button {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            display: inline-block;
        }

        .success-button {
            background-color: #28a745;
            color: white;
            cursor: pointer;
            margin-right: 5px;
        }

        .success-button:hover {
            background-color: #218838;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .danger-button {
            background-color: #dc3545;
            color: white;
            cursor: pointer;
            margin-left: 5px;
        }

        .danger-button:hover {
            background-color: #c82333;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="email-container" style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; padding: 20px; background-color: #f4f4f4;">

        <div class="content" style="background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);">
            <div class="header" style="text-align: center; margin-bottom: 20px;">
                <img src="<?php echo e($message->embed(public_path('assets/images/neoehs.png'))); ?>"
                    alt="NEO EHS Logo"
                    style="max-width: 200px;">
            </div>

            <p>Hi <strong><?php echo e($details['username']); ?></strong>,</p>

            <p>We’ve received a request to reset your password. To proceed with the reset, please use the following One-Time Password (OTP):</p>

            <p><strong>OTP:</strong> <strong><?php echo e($details['otp']); ?></strong></p>

            <p>This OTP is valid for the next <strong><?php echo e($details['expire']); ?></strong> minutes. Please ensure to enter it promptly on the password reset page to complete the process.</p>

            <p>If you did not request a password reset, please ignore this email. Your account is secure, and no changes will be made.</p>
        </div>

        <div class="footer" style="text-align: center; margin-top: 30px; font-size: 12px; color: #777;">
            <p>&copy; <?php echo e(date('Y')); ?> NEO-EHS. All rights reserved.</p>
        </div>

    </div>

</body>

</html><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\emails\password\otp.blade.php ENDPATH**/ ?>