<style>
    #legalRegisterCarBuisnessWiseCount {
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

<div id="legalRegisterCarBuisnessWiseCount"></div>



<script>
    var chartData = <?php echo json_encode($chartData, 15, 512) ?>;



    if (!chartData.series.length || chartData.series.every(series => series.data.every(value => value === 0))) {
        document.getElementById("legalRegisterCarBuisnessWiseCount").innerHTML = "<div class='no-data'>No Data Found</div>";
    } else {
        var colors = ['#FF5733', '#33FF57', '#3357FF'];

        var options = {
            series: chartData.series,
            chart: {
                type: 'bar',
                height: 350,
                stacked: true,
                toolbar: {
                    show: true
                },
                zoom: {
                    enabled: true
                },
                events: {
                    dataPointSelection: function(event, chartContext, config) {
                        const seriesIndex = config.seriesIndex;
                        const dataPointIndex = config.dataPointIndex;

                        const selectedSeries = chartData.series[seriesIndex];
                        const encryptedBuId = selectedSeries.encrypted_id;

                        const selectedMonth = chartData.categories[dataPointIndex];
                        const selectedMonthNumber = dataPointIndex + 1;
                        const url = "<?php echo e(admin_url('legal-register/legal-register-car/list')); ?>";

                        legalMonthWiseRedirectUrl('legal_register_car_month_wise', selectedMonth, encryptedBuId, url);
                    }

                }
            },
            colors: colors,
            responsive: [{
                breakpoint: 480,
                options: {
                    legend: {
                        position: 'bottom',
                        offsetX: -10,
                        offsetY: 0
                    }
                }
            }],
            plotOptions: {
                bar: {
                    horizontal: false,
                    borderRadius: 10,
                    borderRadiusApplication: 'end',
                    borderRadiusWhenStacked: 'last'
                }
            },
            dataLabels: {
                enabled: true,
                style: {
                    fontSize: '12px',
                    fontWeight: 'bold'
                }
            },
            xaxis: {
                type: 'category',
                categories: chartData.categories,
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center'
            },
            fill: {
                opacity: 1
            }
        };

        var chart = new ApexCharts(document.querySelector("#legalRegisterCarBuisnessWiseCount"), options);
        chart.render();
    }
</script>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\dashboard_chart\legal_register_car_month_wise.blade.php ENDPATH**/ ?>