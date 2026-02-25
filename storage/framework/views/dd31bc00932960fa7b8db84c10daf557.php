    <style>
        #observationStatusPie {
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

    <div id="observationStatusPie"></div>

    <script>
        var formattedData = <?php echo json_encode($formattedData, 15, 512) ?>;


        // Check if no data or all values are zero
        if (
            !formattedData ||
            !formattedData.series ||
            formattedData.series.every(v => v === 0)
        ) {
            document.getElementById("observationStatusPie").innerHTML =
                "<div class='no-data'>No Data Found</div>";
        } else {

            var baseUrl = "<?php echo e(admin_url('observation/list')); ?>";
            var options = {
                chart: {
                    type: 'pie',
                    height: 450,
                    toolbar: {
                        show: true
                    },
                    events: {
                        dataPointSelection: function(event, chartContext, config) {

                            if (config.dataPointIndex < 0) return;

                            if (!formattedData.status) return;

                            var statusCode = formattedData.status[config.dataPointIndex];
                            var count = formattedData.series[config.dataPointIndex];

                            if (typeof statusCode === 'undefined' || count === 0) return;

                            window.location.href =
                                baseUrl + "?dashboard_obsstatus=" + statusCode;
                        }
                    }

                },

                labels: formattedData.labels,
                series: formattedData.series,
                colors: [
                    '#e70c0cff', '#15c01aff', '#17cac4ff', '#d3a20dff', '#1269ccff',
                    '#c70670ff', '#386127ff', '#d37373ff', '#066675ff', '#d81515ff'
                ],
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'center'
                },
                dataLabels: {
                    enabled: true
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " Observations";
                        }
                    }
                }
            };

            var chart = new ApexCharts(
                document.querySelector("#observationStatusPie"),
                options
            );

            chart.render();
        }
    </script><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\dashboard\observation_status_wise.blade.php ENDPATH**/ ?>