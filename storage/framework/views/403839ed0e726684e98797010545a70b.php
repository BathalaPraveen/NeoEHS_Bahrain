  <style>
      #quizStatusChart {
          width: 100%;
          height: 360px;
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
  <div id="quizStatusChart"></div>
  <script>
      var chartData = <?php echo json_encode($formattedData, 15, 512) ?>;
      var briefingId = <?php echo json_encode($briefingId, 15, 512) ?>;

      if (!chartData || !chartData.series || chartData.series.length === 0 || chartData.series.reduce((a, b) => a + b,
              0) === 0) {
          document.getElementById("quizStatusChart").innerHTML = "<div class='no-data'>No Data Found</div>";
      } else {
          var options = {
              series: chartData.series,
              labels: chartData.labels,
              chart: {
                  type: 'pie',
                  height: 360,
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
                          //   var labelClicked = chartData.labels[config.dataPointIndex];
                          quizRedirectUrl();
                      }
                  }
              },
              colors: ['#F39C12', '#4f9a1c'],
              dataLabels: {
                  enabled: true
              },
              legend: {
                  position: 'bottom'
              },
          };

          var chart = new ApexCharts(document.querySelector("#quizStatusChart"), options);
          chart.render();
      }
  </script>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\dashboard_chart\quiz_status.blade.php ENDPATH**/ ?>