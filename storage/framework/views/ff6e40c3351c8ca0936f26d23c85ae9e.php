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

        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 80%;
            margin: auto;
            border: 1px solid #ccc;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #0056A7;
            color: white;
        }
    </style>
</head>

<body>

    <div>
        <div class="container">
            <p><strong>Registration Details</strong></p>
            <p><strong>Hi User,Welcome</strong></p>
            <p><strong>Login Credentials </strong></p>
            <p>Use this Credentials to Login</p>
            <table>
                <tr>
                    <td><strong>User Name:</strong></td>
                    <td><?php echo e($details['username'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>Password:</strong></td>
                    <td><?php echo e($details['password_text'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>Created at:</strong></td>
                    <td><?php echo e(Displaydateformat($details['created_at'])); ?></td>
                </tr>
                <tr>
                    <td><strong>Login Url:</strong></td>
                    <td> <a href="<?php echo e(admin_url('login')); ?>"><?php echo e(admin_url('login')); ?></a>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <br>
    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">


</body>

</html>


<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\employee\email\employee_credentials_mail.blade.php ENDPATH**/ ?>