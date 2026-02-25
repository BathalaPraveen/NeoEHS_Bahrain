<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Successful Login Notification</title>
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
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            display: inline-block;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            margin-top: 20px;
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
                <img src="<?php echo e($message->embed(public_path('assets/images/neoehs.png'))); ?>" alt="NEO EHS Logo"
                    style="max-width: 200px;" />
            </div>

            <h2><?php echo e($details['message']); ?></h2>

            <p>Dear <strong><?php echo e(getusername($details['action_taken_by'])); ?></strong>,</p>

            <p>We are pleased to inform you that a successful login to your account has been detected. Below are the
                details of the login activity:</p>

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
            </ul>


            <p>If you recognize this login attempt, no further action is required. However, if you did not initiate this
                login, we highly recommend that you update your password immediately to ensure the security of your
                account.</p>

            <p>If you need assistance with resetting your password or have any concerns regarding this login, please do
                not hesitate to contact us.</p>

            <p>Thank you for using our services. Stay safe!</p>

            <div class="footer" style="text-align: center; font-size: 12px; color: #777;">
                <p>&copy; <?php echo e(date('Y')); ?> NEO-EHS. All rights reserved.</p>
            </div>
        </div>

    </div>
</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\emails\success_login.blade.php ENDPATH**/ ?>