<style>
    #legalRegisterOpenCloseStatusWise {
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

<?php
    $statusLabels = $statusLabels = [
        'OPEN' =>encryptId(ACT_PENDING),
        'Closed' => encryptId(ACT_CLOSED),
    ];

    $statusColors = [
        'OPEN' => '#0d6dfa',
        'Closed' => '#20c997',
    ];

    $dashboard = encryptId('dashboard');

    $status_map = collect($statusLabels)->mapWithKeys(fn($code, $label) => [$label => ($code)]);
    $chartColorsNotification = collect($formattedData['labels'])
        ->map(fn($label) => $statusColors[$label] ?? '#000000')
        ->values();
?>

<div id="legalRegisterOpenCloseStatusWise"></div>

<script>
    var auditeeFormopenclose = <?php echo json_encode($formattedData, 15, 512) ?>;

    var notificationLable = <?php echo json_encode($status_map, 15, 512) ?>;
    var chartColorsNotification = <?php echo json_encode($chartColorsNotification, 15, 512) ?>;

    if (!auditeeFormopenclose ||
        !auditeeFormopenclose.series ||
        auditeeFormopenclose.series.length === 0 ||
        auditeeFormopenclose.series.every(value => value === 0)) {
        document.getElementById("legalRegisterOpenCloseStatusWise").innerHTML =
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
                        const encryptedStatus = notificationLable[statusLabel];
                        const url = "<?php echo e(admin_url('legal-register/legal-register-act/list')); ?>" ;
                        // const url = "<?php echo e(admin_url('legal-register/legal-register-form/list/')); ?>" + dashboard;
                        redirectchartUrl('form_status', encryptedStatus, url);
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

        var chart = new ApexCharts(document.querySelector("#legalRegisterOpenCloseStatusWise"), options);
        chart.render();
    }
</script>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\dashboard_chart\legal_register_open_close.blade.php ENDPATH**/ ?>