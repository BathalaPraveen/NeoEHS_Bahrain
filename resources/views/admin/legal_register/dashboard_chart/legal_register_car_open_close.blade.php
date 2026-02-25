<style>
    #legalRegisterCarOpenCloseStatusWise {
        width: 100%;
        height: 450px;
    }

    .no-data {
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        font-size: 18px;
        font-weight: bold;
        color: red;
    }
</style>

@php
    $statusLabels = $statusLabels = [
        'Open' => LEGAL_FORM_OPENED,
        'Closed' => LEGAL_FORM_CLOSED,
    ];

    $statusColors = [
        'Open' => '#0d6dfa',
        'Closed' => '#20c997',
    ];

    $status_map = collect($statusLabels)->mapWithKeys(fn($code, $label) => [$label => encryptId($code)]);
    $chartColorsNotification = collect($formattedData['labels'])
        ->map(fn($label) => $statusColors[$label] ?? '#000000')
        ->values();
@endphp

<div id="legalRegisterCarOpenCloseStatusWise"></div>

<script>
    var auditeeFormopenclose = @json($formattedData);

    var notificationopencloseEncryptedStatus = @json($status_map);
    var chartColorsNotification = @json($chartColorsNotification);

    if (!auditeeFormopenclose ||
        !auditeeFormopenclose.series ||
        auditeeFormopenclose.series.length === 0 ||
        auditeeFormopenclose.series.every(value => value === 0)) {
        document.getElementById("legalRegisterCarOpenCloseStatusWise").innerHTML =
            "<div class='no-data'>No Data Found</div>";
    } else {
        var options = {
            series: auditeeFormopenclose.series,
            chart: {
                type: 'pie',
                height: 400,
                background: 'transparent',
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                },
                events: {
                    dataPointSelection: function(event, chartContext, config) {
                        const index = config.dataPointIndex;
                        const statusLabel = chartContext.w.globals.labels[index];
                        const encryptedStatus = notificationopencloseEncryptedStatus[statusLabel];
                        const url = "{{ admin_url('legal-register/legal-register-car/list') }}";
                        redirectchartUrl('legal_form_open_close', encryptedStatus, url);
                    }
                }
            },
            labels: auditeeFormopenclose.labels,
            colors: chartColorsNotification,
            dataLabels: {
                enabled: true
            },
            legend: {
                position: 'bottom'
            },
            title: {
                align: 'left',
                style: {
                    fontSize: '18px',
                    fontWeight: 'bold'
                }
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        height: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        var chart = new ApexCharts(document.querySelector("#legalRegisterCarOpenCloseStatusWise"), options);
        chart.render();
    }
</script>
