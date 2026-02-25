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
    <div class="email-container"
        style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; padding: 20px; background-color: #f4f4f4;">

        <div class="content"
            style="background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);">
            <div class="header" style="text-align: center; margin-bottom: 20px;">
                <img src="<?php echo e($message->embed('public/assets/images/neoehs.png')); ?>" alt="NEO EHS Logo"
                    style="max-width: 200px;" />
            </div>

            <p>Dear <strong><?php echo e(getusername($details['action_taken_by'])); ?></strong>,</p>

            <p>We have detected an unsuccessful or potentially illegal login attempt to your account. Below are the details of the login attempt:</p>
            <ul>
                <li><strong>Device:</strong> <?php echo e($details['platform']); ?></li>
                <li><strong>Browser:</strong> <?php echo e($details['browser']); ?></li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['ip'] != '::1' && $details['ip'] != '127.0.0.1'): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['locationData'] && $details['locationData']->country): ?>
                        <li><strong>Country:</strong> <?php echo e($details['locationData']->country); ?></li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['locationData'] && $details['locationData']->region): ?>
                        <li><strong>Region:</strong> <?php echo e($details['locationData']->region); ?></li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['locationData'] && $details['locationData']->city): ?>
                        <li><strong>City:</strong> <?php echo e($details['locationData']->city); ?></li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <li><strong>IP Address:</strong> <?php echo e($details['ip']); ?></li>
                <li><strong>Attempt Time:</strong> <?php echo e($details['attempt_time']); ?></li> <!-- Assuming the attempt time is provided -->
            </ul>

            <p>If you did not attempt to log in from this device, please consider securing your account by changing your password immediately.</p>
            <p>If you believe this attempt was made in error or need further assistance, please contact support.</p>
        </div>

        <div class="footer" style="text-align: center; margin-top: 30px; font-size: 12px; color: #777;">
            <p>&copy; <?php echo e(date('Y')); ?> NEO-EHS. All rights reserved.</p>
        </div>

    </div>

</body>


</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\emails\invalid_login.blade.php ENDPATH**/ ?>