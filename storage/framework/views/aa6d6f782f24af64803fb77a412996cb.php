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

    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
        style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
        <tr>
            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                    Dear <?php echo e($details['cont_name']); ?>,
                </p>
                <!-- Employee Details Table -->
                <table role="presentation" border="1" cellpadding="5" cellspacing="0"
                    style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
                    <tbody>
                        <tr>
                            <td colspan="4" align="center" style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                                <b>Contractor Details</b>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><b>Name</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><?php echo e($details['cont_name']); ?></td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><b>Company</b></td>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><?php echo e(getCompanyname($details['cont_company'])); ?></td>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><b>Location</b></td>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><?php echo e(getLocationname($details['cont_location'])); ?></td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><b>Unit</b></td>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><?php echo e(getUnitname($details['cont_unit'])); ?></td>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><b>Department</b></td>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><?php echo e(getDepartment($details['cont_dept'])); ?></td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><b>Created By</b></td>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><?php echo e(getUsername($details['created_by'])); ?></td>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><b>Created Date & Time</b></td>
                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"><?php echo e(Displaydatetimeformat($details['created_at'])); ?></td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>
    <br>
    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">


</body>

</html><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\emails\contractor\register.blade.php ENDPATH**/ ?>