@php
$plantLogoPath = isset($terminallogo) && !empty($terminallogo) ? public_path($terminallogo) : '';
$start_date = !empty($editData->tr_start_date) ? \Carbon\Carbon::parse($editData->tr_start_date)->format('d-m-Y') : '-';
$end_date = !empty($editData->tr_end_date) ? \Carbon\Carbon::parse($editData->tr_end_date)->format('d-m-Y') : '-';
$start_time = !empty($editData->tr_start_time) ? \Carbon\Carbon::parse($editData->tr_start_time)->format('H:i') : '-';
$end_time = !empty($editData->tr_end_time) ? \Carbon\Carbon::parse($editData->tr_end_time)->format('H:i') : '-';
$sdate = $start_date . ' ' . $start_time . ' TO ' . $end_date . ' ' . $end_time;
@endphp

<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-size: 13px;
            margin: 0;
            font-family: 'Open Sans', sans-serif;
        }

        .pm-certificate-container {
            position: relative;
            height: 100%;
            padding: 30px;
            color: #333;
        }

        .pm-certificate-border {
            padding: 30px;
            color: #333;
            box-shadow: 0 0 5px rgba(0, 0, 0, .5);
        }

        .pm-certificate-title h1 {
            text-align: center;
            text-transform: uppercase;
            font-size: 60px;
            letter-spacing: 5px;
            margin: 0;
        }

        .pm-certificate-title h4 {
            text-align: center;
            margin: 0;
            font-weight: 500;
        }

        .pm-certificate-block {
            width: 100%;
            text-align: center;
        }

        .border-bottom {
            border-bottom: 1px solid #000000c9;
            padding-bottom: 5px;
            font-size: 20px;
            font-weight: bold;
            font-style: oblique;
        }

        #document-container {
            background-image: url("{{ public_path('assets/images/certificate/Certificate-design_1.png') }}");
            width: 100%;
            height: 100%;
            background-size: cover;
        }
    </style>
</head>

<body>
    <div id="document-container" class="pm-certificate-container text-center">
        <div class="pm-certificate-border">
            <div class="pm-certificate-title">
                <div style="text-align: center;">
                    <img src="{{ public_path('assets/pdf-images/logo-img.png') }}" style="width:20%;">
                </div>

                <h1>{{ __('training.cert_title') }}</h1>
                <h4>{{ __('training.cert_of') }}</h4>
                <h4>{{ __('training.cert_completion') }}</h4>
            </div>

            {{-- Body --}}
            <div class="pm-certificate-block">
                <p style="font-size:20px;">{{ __('training.cert_presented_to') }}</p>
                <p class="border-bottom">{{ $empName->employee_name ?? '-' }}</p>

                <p style="font-size:20px; margin-top:30px;">{{ __('training.cert_recognition') }}</p>
                <p class="border-bottom">{{ $sdate }}</p>
            </div>

            {{-- Footer --}}
            <div class="pm-certificate-footer" style="text-align:center; margin-top:30px;">
                <img src="{{ public_path('assets/pdf-images/logo-img.png') }}" style="width:20%;">
                <p style="font-size:18px; font-weight:bold; margin-top:10px;">
                    {{ __('training.cert_system_generated') }}
                </p>
            </div>
        </div>
    </div>
</body>

</html>