<style>
    #learningmonth {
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
 
<div id="learningmonth"></div>
 
<script>
    var formattedData = <?php echo json_encode($formattedData, 15, 512) ?>;
 
    if (!formattedData || formattedData.series.every(item => item.data.every(v => v === 0))) {
        document.getElementById("learningmonth").innerHTML = "<div class='no-data'>No Data Found</div>";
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
                '#1ABC9C',
                '#8E44AD',
                '#ffc000',
                '#FF33A1',
                '#FFC300',
                '#8E44AD',
                '#1ABC9C',
                '#E74C3C',
                '#3498DB',
                '#F39C12'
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
 
        var chart = new ApexCharts(document.querySelector("#learningmonth"), options);
        chart.render();
    }
</script><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\dashboard_chart\learning_month_report.blade.php ENDPATH**/ ?>