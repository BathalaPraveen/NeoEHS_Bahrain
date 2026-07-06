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
            <p><strong>{{ __('administration.regist_details') }}</strong></p>
            <p><strong>{{ __('administration.user_welcome') }}</strong></p>
            <p><strong>{{ __('administration.login_creadentials') }} </strong></p>
            <p>{{ __('administration.use_credential_login') }}</p>
            <table>
                <tr>
                    <td><strong>{{ __('administration.user_name') }}</strong></td>
                    <td>{{ $details['username'] ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('administration.password') }}</strong></td>
                    <td>{{ $details['password_text'] ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.created_at') }}</strong></td>
                    <td>{{ Displaydateformat($details['created_at']) }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('administration.login_url') }}</strong></td>
                    <td> <a href="{{ admin_url('login') }}">{{ admin_url('login') }}</a>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <br>
    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">
</body>
</html>
