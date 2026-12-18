<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 80%; margin: auto; border: 1px solid #ccc; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #0056A7; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th colspan="2">{{ __('hira.hira_atar_details') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="2">{{ __('hira.hira_atar_created_notification') }}</td>
                </tr>
                @if (is_array($details) && !empty($details['atar_id']))
                <tr>
                    <td><strong>{{ __('hira.atar_id') }}:</strong></td>
                    <td>{{ $details['atar_id'] }}</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>
