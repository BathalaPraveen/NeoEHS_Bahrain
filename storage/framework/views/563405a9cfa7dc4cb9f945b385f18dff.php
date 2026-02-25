<style>
    #obervationmonthwise {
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

<div id="obervationmonthwise"></div>

<script>
    var formattedData = <?php echo json_encode($formattedData, 15, 512) ?>;
    if (!formattedData || formattedData.series.every(item => item.data.every(v => v === 0))) {
        document.getElementById("obervationmonthwise").innerHTML = "<div class='no-data'>No Data Found</div>";
    } else {
        var options = {
            chart: {
                type: 'bar',
                height: 350,
                stacked: true,
                stackType: 'normal'
            },
            series: formattedData.series,
            colors: [
                '#e70c0cff', '#7dbb7f', '#53c1be', '#ffd966', '#4a90e2',
                '#eb2f96', '#b6d7a8', '#f4cccc', '#a2c4c9', '#e06666'
            ],
            xaxis: {
                categories: formattedData.categories
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center'
            },
            tooltip: {
                shared: true,
                intersect: false
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    borderRadius: 4
                }
            },
            dataLabels: {
                enabled: false
            }
        };

        var chart = new ApexCharts(document.querySelector("#obervationmonthwise"), options);
        chart.render();
    }
</script><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\dashboard\observationMonth.blade.php ENDPATH**/ ?>