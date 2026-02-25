<style>
    #legalRegisterMonthWise {
        width: 100%;
        height: 400px;
        position: relative;
    }

    .no-data {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 18px;
        font-weight: bold;
        color: #dc3545;
        text-align: center;
    }
</style>

<div id="legalRegisterMonthWise"></div>

<?php
    // Extract months
    $months = collect($legal_form_month_wise)->pluck('month');

    $legal_form = [];
    foreach ($legal_form_month_wise as $item) {
        foreach (array_keys($item['legal_form']) as $hazardId) {
            $legal_form[] = $hazardId;
        }
    }

    $legal_form = array_values(array_flip(array_flip($legal_form)));

    $series = [];

    foreach ($legal_form as $id) {
        $series[] = [
            'id' => ($id),
            'name' => getActname($id),
            'data' => array_map(function ($monthData) use ($id) {
                return $monthData['legal_form'][$id] ?? 0;
            }, $legal_form_month_wise->toArray()),
        ];
    }
?>


<script>
    (function() {
        const categories = <?php echo json_encode($months, 15, 512) ?>;
        const seriesData = <?php echo json_encode($series, 15, 512) ?>;


        if (!seriesData || seriesData.length === 0 || seriesData.every(s => s.data.every(v => v === 0))) {
            const noDataDiv = document.createElement('div');
            noDataDiv.className = 'no-data';
            noDataDiv.innerText = 'No data available';
            document.getElementById('legalRegisterMonthWise').appendChild(noDataDiv);
            return;
        }

        const chartOptions = {
            chart: {
                type: 'bar',
                height: 400,
                stacked: true,
                toolbar: {
                    show: true
                },
                events: {
                    dataPointSelection: function(event, chartContext, config) {
                        const seriesIndex = config.seriesIndex;
                        const dataPointIndex = config.dataPointIndex;
                        const seriesItem = chartOptions.series[seriesIndex];
                        const month = categories[dataPointIndex];
                        const selectedMonthNumber = dataPointIndex + 1;
                        const encryptedId = seriesItem.id;
                        // const url = "<?php echo e(admin_url('legal-register/legal-register-form/list/')); ?>" + dashboard;
                        const url = "<?php echo e(admin_url('legal-register/legal-register-act/list/')); ?>";

                        legalMonthWiseRedirectUrl('legal_month_wise', month, encryptedId,url);
                    }
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '45%',
                }
            },
            dataLabels: {
                enabled: true
            },
            xaxis: {
                categories: categories,
                title: {
                    text: 'Month'
                }
            },
            yaxis: {
                title: {
                    text: 'Count'
                }
            },
            legend: {
                position: 'bottom'
            },
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: val => `${val}`
                }
            },
            series: seriesData
        };

        const chart = new ApexCharts(document.querySelector("#legalRegisterMonthWise"), chartOptions);
        chart.render();
    })();
</script>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\dashboard_chart\legal_register_status_month_wise.blade.php ENDPATH**/ ?>