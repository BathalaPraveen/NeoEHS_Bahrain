<style>
    #legalRegisterCarStatusWiseStatus {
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
    // Status name => encrypted ID
    $status_map = [
        'Car Pending' => encryptId(LEGAL_CAR_PENDING),
        'Responsible Person Action Pending' => encryptId(LEGAL_CAR_RES_ACTION_PENDING),
        'Responsible Person Accepted' => encryptId(LEGAL_CAR_RES_ACCEPT),
        'Responsible Person Rejected' => encryptId(LEGAL_CAR_RES_REJECTED),
        'First Level Approval Pending' => encryptId(LEGAL_CAR_FINAL_APPROVAL_PENDING),
        'First Level Approver Approved - Closed' => encryptId(LEGAL_CAR_FINAL_APPROVAL_APPROVED),
        'First Level Approver Rejected' => encryptId(LEGAL_CAR_FINAL_APPROVAL_REJECTED),
        'Irrelevent - Closed' => encryptId(LEGAL_CAR_IRRELEVENT),
        'Duplicate - Closed' => encryptId(LEGAL_CAR_DUPLICATE),
    ];

    // Status name => color
    $status_colors = [
        'Car Pending' => '#FFC658',
        'Responsible Person Action Pending' => '#0EA5E8',
        'Responsible Person Accepted' => '#198754',
        'First Level Approval Pending' => '#0EA5E8',
        'Responsible Person Rejected' => '#FB4242',
        'First Level Approver Approved - Closed' => '#21CE9E',
        'First Level Approver Rejected' => '#FB4242',
        'Irrelevent - Closed' => '#21CE9E',
        'Duplicate - Closed' => '#21CE9E',
    ];

    // Build color array in the order of labels
    $color_array = [];
    foreach ($formattedData['labels'] as $label) {
        $color_array[] = $status_colors[$label] ?? '#999999';
    }
?>

<div id="legalRegisterCarStatusWiseStatus"></div>

<script>
    var auditeeFormStatusData = <?php echo json_encode($formattedData, 15, 512) ?>;
    console.log(auditeeFormStatusData);

    var encryptedcar = <?php echo json_encode($status_map, 15, 512) ?>;
    var donutColors = <?php echo json_encode($color_array, 15, 512) ?>;

    // Proper data presence check
    var hasNoData = !auditeeFormStatusData ||
        !auditeeFormStatusData.series ||
        auditeeFormStatusData.series.length === 0 ||
        auditeeFormStatusData.series.every(s => s === 0 || (s.data && s.data.every(v => v === 0)));

    if (hasNoData) {
        document.getElementById("legalRegisterCarStatusWiseStatus").innerHTML =
            "<div class='no-data'>No Data Found</div>";
    } else {
        var options = {
            series: auditeeFormStatusData.series,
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
                        const encryptedStatus = encryptedcar[statusLabel];
                        const url = "<?php echo e(admin_url('legal-register/legal-register-car/list')); ?>";
                        redirectchartUrl('legal_car_status_wise', encryptedStatus, url);
                    }
                }
            },
            labels: auditeeFormStatusData.labels,
            colors: donutColors,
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

        var chart = new ApexCharts(document.querySelector("#legalRegisterCarStatusWiseStatus"), options);
        chart.render();
    }
</script>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\dashboard_chart\legal_register_car_status_wise.blade.php ENDPATH**/ ?>