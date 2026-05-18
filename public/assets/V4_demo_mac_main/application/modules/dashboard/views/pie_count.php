<style type="text/css">
   canvas#pieChart {




    
}

</style>

<div class="card" style="height: 400px;">
    <div class="card-header">
        
        <h3 class="card-title">HSSE Master Plan</h3>
    </div>

    <div class="card-body">
        <div class="chart-responsive">
           <div class="col-md-2">

          </div>
         
          <div class="clearfix"></div>

          <div class="col-md-10">

              <ul class="chart-legend clearfix">
                      <li>
                          
                          <i class="far fa-circle text-danger"></i> Overdue &nbsp;&nbsp;&nbsp;&nbsp;
                          <i class="far fa-circle text-success"></i> Completed &nbsp;&nbsp;&nbsp;&nbsp;
                          <i class="far fa-circle text-warning"></i> Postpone &nbsp;&nbsp;&nbsp;&nbsp;
                          <i class="far fa-circle text-info"></i> Processing
                      </li>
                      
                      
                    </ul>&nbsp;&nbsp;&nbsp;&nbsp;
                      <canvas id="pieChart" height="99" width="199" class="chartjs-render-monitor" style="display: block; width: 199px; height: 99px;"></canvas>



          </div>



           

                   
                    </div>
                    <!-- ./chart-responsive -->
                  <!-- /.col -->
                  

    </div>


</div>

<style>
    #chartdiv {
        width: 100%;
        height: 500px;
    }

</style>

<script>
   $(function () {
   $('#dashslider').carousel({
  interval: 2000
})
    
 var pieChartCanvas = $('#pieChart').get(0).getContext('2d')
    var pieData        = {
      labels: [
          'Program Overdue', 
          'Program Completed',
          'Program Postpone', 
          'Program Processing', 
         
      ],
      datasets: [
        {
          data: <?php echo json_encode($programpiedata) ;?>,
          backgroundColor : ['#f56954', '#00a65a', '#f39c12', '#00c0ef'],
        }
      ]
    }
    var pieOptions     = {
      legend: {
        display: false
      }
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var pieChart = new Chart(pieChartCanvas, {
      type: 'doughnut',
      data: pieData,
      options: pieOptions      
    })
    
   
});
</script>

