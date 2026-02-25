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
            <p><strong>{{ $details['title'] }}</strong></p>
            <p><strong>Hi User,</strong></p>
            <p><strong>{{ $details['safety_briefing_auto_id'] }} has been {{ $details['subject'] }}
                    {{ $details['action_taken'] }}
                </strong></p>
            <table>
                <tr>
                    <th colspan="2">Registered Contractor Company</th>
                </tr>
                <tr>
                    <td><strong>Business Unit:</strong></td>
                    <td>{{ $details['businees_unit_name'] ?? '' }}</td>
                </tr>
                @if ($details['businees_unit_name'] != 'Rapid Rail')
                    <tr>
                        <td><strong>Location:</strong></td>
                        <td>{{ $details['location'] ?? '' }}</td>
                    </tr>
                @else
                    <tr>
                        <td><strong>Sub Location:</strong></td>
                        <td>{{ $details['location'] ?? '' }}</td>
                    </tr>
                @endif
                <tr>
                    <td><strong>Company Name:</strong></td>
                    <td>{{ $details['company_name'] ?? '' }}</td>
                </tr>
            </table>
        </div>

        </table>
    </div>

    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">

    <footer style="font-size: 14px; color: #666; text-align: center;">
        <a href="{{ $details['web_link'] }}"><button class="success-button">View</button></a>
    </footer>
    </div>

</body>

</html>
