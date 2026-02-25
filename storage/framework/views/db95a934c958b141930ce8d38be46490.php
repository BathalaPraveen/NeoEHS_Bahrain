<!DOCTYPE html>
<html>

<head>
    <style>
        .buttons {
            text-align: center;
            margin-top: 20px;
        }

        .success-button {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            background-color: #28a745;
            color: white;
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
    <div class="container">
        

        <table>
            <thead>
                <tr>
                    <th colspan="2">ToolBox Talk Meeting  Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Meeting ID:</strong></td>
                    <td><?php echo e($details['tr_uni_id']); ?></td>
                </tr>
                    <tr>
                        <td><strong>Reporter Name:</strong></td>
                        <td><?php echo e(getUsername($details['tr_reporter_id'])); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Reporter Designation:</strong></td>
                        <td><?php echo e(getUserdesignation($details['tr_reporter_desg_id'])); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Reported Date & Time:</strong></td>
                        <td><?php echo e(Displaydatetimeformat($details['tr_report_datetime'])); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Company:</strong></td>
                        <td><?php echo e(getCompanyname($details['tr_comp_id'])); ?></td>
                    </tr>
                <tr>
                    <td><strong>Location:</strong></td>
                    <td><?php echo e(getLocationname($details['tr_area_id']) ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>Unit:</strong></td>
                    <td><?php echo e(getUnitname($details['tr_unit_id']) ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>Department:</strong></td>
                    <td><?php echo e(getDepartment($details['tr_dept_id']) ?? ''); ?></td>
                </tr>
                
            </tbody>
        </table>
    </div>

    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">

</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\email\toolemail.blade.php ENDPATH**/ ?>