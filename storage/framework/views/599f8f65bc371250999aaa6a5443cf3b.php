<html>

<head>
    <style>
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
    </style>
</head>

<body>

    <div
        style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; padding: 20px; border: 1px solid #eaeaea; border-radius: 8px; background-color: #f9f9f9; max-width: 600px; margin: auto;">
        <h2 style="margin-top: 0; color: #0056b3; text-align: center; font-size: 24px;">
            <?php echo e($details['title']); ?> <span style="font-weight: 400;"></span>
        </h2>

        <p style="font-size: 16px; margin-bottom: 20px;">
            <strong><?php echo e($details['message']); ?></strong>
        </p>

        <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">

        <footer style="font-size: 14px; color: #666; text-align: center;">
            <center>
                <a href="<?php echo e($details['web_link']); ?>"><button class="success-button">View</button></a>
            </center>
        </footer>
    </div>

</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\email\legalregister_act_notify_mail.blade.php ENDPATH**/ ?>