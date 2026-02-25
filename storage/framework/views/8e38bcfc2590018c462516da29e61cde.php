<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
            background: url('<?php echo e(asset('assets/admin/images/brand-logos/neologin.jpg')); ?>') no-repeat left center fixed;
            background-size: cover;
            text-align: center;
            color: #fff;
            animation: fadeIn 1.2s ease-in-out;
        }

        .container {
            background: rgba(250, 249, 249, 0.7);
            padding: 20px;
            border-radius: 20px;
            width: 50%;
            max-width: 600px;
            height: 450px;
            text-align: center;
            margin: auto;
            margin-left: 950px;
            margin-right: 10%;
            margin-top: 8%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .message {
            font-size: 24px;
            margin-bottom: 20px;
            color: #f5f5f5;
        }

        .message img {
            width: 150px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        .code {
            color: #e05a4a;
            font-size: 100px;
            text-shadow: 3px 3px 5px rgba(0, 0, 0, 0.8);
            animation: pulse 3s infinite;
        }

        h4 {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        h4:hover {
            color: #536bf5;
        }

        button {
            padding: 12px 25px;
            background: #2c4f82;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            transition: background 0.4s ease, transform 0.3s ease;
        }

        button:hover {
            background: #e05a4a;
            transform: scale(1.1);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes pulse {
            0% {
                opacity: 0.8;
            }

            50% {
                opacity: 1;
            }

            100% {
                opacity: 0.8;
            }
        }

        @media (max-width: 768px) {
            body {
                background-position: center;
            }

            .container {
                width: 90%;
                margin-right: 5%;
            }

            .code {
                font-size: 60px;
            }

            button {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .code {
                font-size: 40px;
            }

            button {
                font-size: 12px;
                padding: 8px 16px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="message">
            <img id="dark-logo" src="<?php echo e(asset('assets/admin/images/brand-logos/logo.svg')); ?>" alt="Logo">
            <div class="code" style="margin-top:-12px;">
                <?php echo $__env->yieldContent('code'); ?>
            </div>
            <h4><?php echo $__env->yieldContent('message'); ?></h4>
            <a href="<?php echo e(admin_url('home')); ?>"><button>Return to Home</button></a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views/errors/customerrorlayout.blade.php ENDPATH**/ ?>