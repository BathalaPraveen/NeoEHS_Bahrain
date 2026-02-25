<style>
    #legalRegisterFormStatusWise {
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
    $statusLabels = [
        'No Compliance Available' => NO_COMPLIANCE_AVAILABLE,
        'Legal Evaluated Pending' => LEGAL_EVALUATED_PENDING,
        'Legal Evaluated Approved' => LEGAL_EVALUATED_APPROVED,
        'Legal Evaluated Rejected' => LEGAL_EVALUATED_REJECTED,
        'Legal Recommended Approved' => LEGAL_RECOMMENDED_APPROVED,
        'Legal Recommended Rejected' => LEGAL_RECOMMENDED_REJECTED,
        'Legal Form Approved & Closed' => LEGAL_APPROVER_APPROVED,
        'Legal Approver Rejected' => LEGAL_APPROVER_REJECTED,
    ];

    $statusColors = [
        'No Compliance Available' => '#0EA5E8',
        'Legal Evaluated Pending' => '#FFC658',
        'Legal Evaluated Approved' => '#21CE9E',
        'Legal Evaluated Rejected' => '#FB4242',
        'Legal Recommended Approved' => '#0EA5E8',
        'Legal Recommended Rejected' => '#FB4242',
        'Legal Form Approved & Closed' => '#21CE9E',
        'Legal Approver Rejected' => '#FB4242',
    ];

    $dashboard = encryptId('dashboard');

    $status_map = collect($statusLabels)->mapWithKeys(fn($code, $label) => [$label => encryptId($code)]);
    $chartColorsNotification = collect($formattedData['labels'])
        ->map(fn($label) => $statusColors[$label] ?? '#000000')
        ->values();
?>

<div id="legalRegisterFormStatusWise"></div>

<script>
    var inspectionFormStatusNotification = <?php echo json_encode($formattedData, 15, 512) ?>;
    var inspectionStatusWiseEncryptStatus = <?php echo json_encode($status_map, 15, 512) ?>;
    var chartColorsNotification = <?php echo json_encode($chartColorsNotification, 15, 512) ?>;
    var dashboard = <?php echo json_encode($dashboard, 15, 512) ?>;


    if (!inspectionFormStatusNotification ||
        !inspectionFormStatusNotification.series ||
        inspectionFormStatusNotification.series.length === 0 ||
        inspectionFormStatusNotification.series.every(value => value === 0)) {
        document.getElementById("legalRegisterFormStatusWise").innerHTML = "<div class='no-data'>No Data Found</div>";
    } else {
        var options = {
            series: inspectionFormStatusNotification.series,
            chart: {
                type: 'donut',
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
                        const encryptedStatus = inspectionStatusWiseEncryptStatus[statusLabel];
                        // const url = "<?php echo e(admin_url('legal-register/legal-register-form/list/')); ?>" + dashboard;
                        const url = "<?php echo e(admin_url('legal-register/legal-register-act/list')); ?>";
                        redirectchartUrl('legal_overall_status', encryptedStatus, url);
                    }
                }
            },
            labels: inspectionFormStatusNotification.labels,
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

        var chart = new ApexCharts(document.querySelector("#legalRegisterFormStatusWise"), options);
        chart.render();
    }
</script>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\dashboard_chart\legal_register_status_wise.blade.php ENDPATH**/ ?>