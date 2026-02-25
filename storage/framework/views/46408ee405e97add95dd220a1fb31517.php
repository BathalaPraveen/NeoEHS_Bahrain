<style>
    #learningbubased {
        width: 100%;
        height: 350px;
        position: relative;
    }

    .no-data {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        font-size: 18px;
        font-weight: 700;
        color: #dc3545;
        text-align: center;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
</style>

<div id="learningbubased"></div>

<script>
    (function() {

        const action_statusData = <?php echo json_encode($action_status, 15, 512) ?>;

        if (!Array.isArray(action_statusData) || action_statusData.length === 0) {
            document.getElementById("learningbubased").innerHTML = "<div class='no-data'>No Data Found</div>";
            return;
        }

        const hasData = action_statusData.some(item => parseInt(item.count, 10) > 0);

        if (!hasData) {
            document.getElementById("learningbubased").innerHTML = "<div class='no-data'>No Data Found</div>";
            return;
        }

        const businessUnits = action_statusData.map(item => item.business_unit);
        const bu_encryptedId = action_statusData.map(item => item.business_unit_id_encrypted);
        const counts = action_statusData.map(item => parseInt(item.count, 10) || 0);

        const series = [{
            name: 'Count',
            data: counts
        }];

        const colors = ['#3B499F', '#6CA2EA', '#F4D03F'];

        const chartOptions = {
            chart: {
                type: 'bar',
                height: 350,
                stacked: false,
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
                        const businessUnit = bu_encryptedId[index];
                       const url = "<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list')); ?>";
                        redirectchartUrl('bu_status', businessUnit,url);

                    }
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '50%',
                }
            },
            colors,
            series,
            xaxis: {
                categories: businessUnits,
                labels: {
                    style: {
                        colors: '#233185',
                        fontWeight: '600'
                    }
                }
            },
            legend: {
                show: true,
                position: 'bottom',
                labels: {
                    colors: '#233185',
                    useSeriesColors: true
                }
            },
            tooltip: {
                shared: false,
                y: {
                    formatter: val => `${val} count`
                }
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    }
                }
            }]
        };

        const chart = new ApexCharts(document.querySelector("#learningbubased"), chartOptions);
        chart.render();

    })();
</script>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\dashboard_chart\learning_bu_based_report.blade.php ENDPATH**/ ?>