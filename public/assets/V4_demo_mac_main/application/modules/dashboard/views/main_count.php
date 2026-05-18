<style type="text/css">
   canvas#pieCharts {


margin: 40px;
  background-image: radial-gradient(#686868, #d4dfe9);
  box-shadow: 5px 5px 5px rgb(68 68 68 / 0.6);
  filter: progid:DXImageTransform.Microsoft.Blur(PixelRadius=3,MakeShadow=true,ShadowOpacity=0.30);
  -ms-filter: "progid:DXImageTransform.Microsoft.Blur(PixelRadius=3,MakeShadow=true,ShadowOpacity=0.30)";
  zoom: 1;
  border-radius: 50%; 

    
}

</style>


<div class="card">
    <div class="card-header">
        
        <h3 class="card-title">MAINTENANCE REPORT </h3>
    </div>
    <div class="card-body">
        <div class="chart-responsive">
          
          <div class="col-md-2">

          </div>
          <div class="clearfix"></div>

          <div class="col-md-10">

              <ul class="chart-legend clearfix">
                      <li><i class="far fa-circle text-info"></i><a style="color: #000;" href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=1"> Scheduled</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="far fa-circle text-warning"></i><a style="color: #000;" href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=2"> In Progress</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="far fa-circle text-success"></i><a style="color: #000;" href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=3"> Completed</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="far fa-circle text-danger"></i><a style="color: #000;" href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=4"> Overdue</a></li>
                      
                      
                    </ul>
                      <canvas id="pieCharts" height="99" width="199" class="chartjs-render-monitor" style="display: block; width: 550px !important; height: 400px !important;"></canvas>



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


</script>

<script>
$(function () {

 var pieChartCanvas = $('#pieCharts').get(0).getContext('2d')
    var pieDatas        = {
      labels: [
          'Scheduled', 
          'In Progress',
          'Completed', 
          'Overdue', 
         
      ],
      datasets: [
        {
          data: <?php echo json_encode($programpiedatas) ;?>,
          backgroundColor : ['#17a2b8', '#ffc107', '#28a745' , '#dc3545'],
          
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
      type: 'pie',
      data: pieDatas,
      options: pieOptions ,
     
  
    })
    
   
});
</script>