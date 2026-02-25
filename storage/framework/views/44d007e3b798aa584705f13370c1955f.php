<style>
    #learningstatus {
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
 
<div id="learningstatus"></div>
 
<script>
    var auditeeFormStatusData = <?php echo json_encode($formattedData, 15, 512) ?>;
 
    console.log("Donut Chart Data: ", auditeeFormStatusData);
 
    if (!auditeeFormStatusData || auditeeFormStatusData.series.length === 0) {
        document.getElementById("learningstatus").innerHTML = "<div class='no-data'>No Data Found</div>";
    } else {
        var options = {
            series: auditeeFormStatusData.series,
            chart: {
                type: 'donut',
                height: 420,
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
                }
            },
            labels: auditeeFormStatusData.labels,
            colors: ['#4f81bd', '#70ad47', '#ffc000', '#4f81bd'],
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
                        height: 360
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };
 
        var chart = new ApexCharts(document.querySelector("#learningstatus"), options);
        chart.render();
    }
</script><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\dashboard_chart\learning_status_report.blade.php ENDPATH**/ ?>