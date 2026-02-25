<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication Code</title>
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
            margin-right: 5px;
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

            <h2>Two-Factor Authentication Code</h2> 

            <p>Dear <strong><?php echo e(getusername($details['action_taken_by'])); ?></strong>,</p>

            <p>You are attempting to log in to your account, and we need to verify your identity. Here is your
                two-factor
                authentication (2FA) code:</p>

            <h3 style="text-align: center; font-size: 28px; color: #333333; font-weight: bold;">
                <?php echo e($details['two_factor_code']); ?>

            </h3>

            <p>This code is valid for the next 10 minutes. Please enter it in the application to complete your login.
            </p>

            <p>If you did not attempt to log ix or did not request this code, please ignore this email or contact us for
                further assistance.</p>

            <center>
                <a href="<?php echo e(admin_url('verify_two_fa_page')); ?>"><button class="success-button">Verify Here</button></a>
            </center>


            <p>Thank you for using our services. Stay secure!</p>

            <div class="footer" style="text-align: center; font-size: 12px; color: #777;">
                <p>&copy; <?php echo e(date('Y')); ?> NEOEHS. All rights reserved.</p>
            </div>
        </div>

    </div>
</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\emails\twoFactorAuthenticationEmail.blade.php ENDPATH**/ ?>