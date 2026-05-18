<style>
    #calendar {
    max-width: 100%;
    margin: 0 auto;
    width:100%;max-height:850px;
    min-height:730px;
  }

   button.fc-today-button.fc-button.fc-button-primary,
   button.fc-dayGridMonth-button.fc-button.fc-button-primary.fc-button-active,
   button.fc-timeGridWeek-button.fc-button.fc-button-primary,
   button.fc-timeGridDay-button.fc-button.fc-button-primary,
   button.fc-listWeek-button.fc-button.fc-button-primary,
    button.fc-dayGridMonth-button.fc-button.fc-button-primary{
    text-transform: capitalize !important;
}
  @media only screen and (max-width: 600px) {
       #calendar {
    max-width: 100%;
    margin: 0 auto;
    width:100%;
    height: auto !important;
    max-height:100% !important;
    min-height:100% !important;
     }
     .fc .fc-button-group{
         display: inline-grid !important;
     }
        
  }


    
</style>
<link rel="stylesheet" href="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar/lib/main.min.css">
  <link rel="stylesheet" href="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar-daygrid/main.min.css">
  <link rel="stylesheet" href="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar-timegrid/main.min.css">
  <link rel="stylesheet" href="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar-bootstrap/main.min.css">
  <script src="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar/lib/main.min.js"></script>

  <script src="<?php echo LAYOUT_PLUG_PATH; ?>chart.js/Chart.min.js"></script>

  <script>
   document.addEventListener('DOMContentLoaded', function() {
       
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
         headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
      },
      initialDate: '<?php echo date('Y-m-d');?>',
      editable: true,
      navLinks: true, // can click day/week names to navigate views
      dayMaxEvents: true, // allow "more" link when too many events
    
       //events: <?php //echo $calendarInfo;?>

       eventSources: [

      {
        url: 'getCalendarInfo',
        method: 'GET',

        failure: function() {
          alert('there was an error while fetching events!');
        },

      }
    ]

    });

    calendar.render();
  });
    
  </script>

  <div class="content-wrapper ">
   

    <!-- Main content -->
     <section class="content">
      <div class="container-fluid">
        <!-- /.row -->
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
             <a href="<?php echo 'http://104.211.139.218/dev_demo/current_demo/neoehs_demo_internal_demo/login'; ?>" class="btn btn-sm btn-primary" style='margin-bottom:13px;' >Back to Neoehs</a>
          </div>
        </div>
      </div>
      <div class="container-fluid">
        <!-- /.row -->
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"></span>

              <div class="info-box-content">
                <span class="info-box-text">Scheduled  <br/> Maintenance</span>
               
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=1"><?php echo $activePTWCount;?></a></span> -->

                <span class="info-box-number"><a href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=1"><?php echo ($MainSchl != "" ? $MainSchl->scheduled : 0) ?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
           <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-warning elevation-1"></span>

              <div class="info-box-content">
                <span class="info-box-text">In Progress <br/> Maintenance</span>
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=4"><?php echo $stopPTWCount;?></a></span> -->
                
                <span class="info-box-number"><a href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=2"><?php echo ($MainInprog != "" ? $MainInprog->inprogres : 0) ?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <!-- fix for small devices only -->
          <div class="clearfix hidden-md-up"></div>

          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"></span>

              <div class="info-box-content">
                <span class="info-box-text">Completed   <br/> Maintenance</span>
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=3"><?php echo $pendingPTWCount;?></a></span> -->

                <span class="info-box-number"><a href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=3"><?php echo ($MainCompleted != "" ? $MainCompleted->completed : 0) ?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
         
           <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"></span>

              <div class="info-box-content">
                <span class="info-box-text">Overdue  <br/> Maintenance</span>
                

                <span class="info-box-number"><a href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=4"><?php echo ($MainOverDue != "" ? $MainOverDue->overdue : 0) ?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
        </div>

       
        <!-- /.row -->

        <!-- Main row -->
        <div class="row">
          <!-- Left col -->
          <div class="col-md-8 calendarsection" >
            <div class="card card-primary">
              <div class="card-body p-0">
                <!-- THE CALENDAR -->
                <div id='calendar' style="width:100%;max-height:850px;min-height:730px;  "></div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        <div class="col-md-4 hsesection">
         
           
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"> Machinery Report - Location Based</h3>

               <!--  <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
                  </button>
                </div> -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                   <div class="pie" style="height: 350px;">
                                <div id="locmeeting" style="width: 100%;height: 100%;"></div> 

                            </div>
                    <!-- ./chart-responsive -->
                  </div>
                  <!-- /.col -->
                  
                  <!-- /.col -->
                </div>
                <!-- /.row -->
              </div>
           
              <!-- /.footer -->
            </div>
 
           <div class="card">
              <div class="card-header">
                <h3 class="card-title"> Maintenance Report</h3>

               <!--  <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
                  </button>
                </div> -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <div class="chart-responsive">
                      <canvas id="pieCharts" height="99" width="199" class="chartjs-render-monitor" style="display: block; width: 199px; height: 99px;"></canvas>
                    </div>
                    <!-- ./chart-responsive -->
                  </div>
                  <!-- /.col -->
                  <div class="col-md-11">
                    <ul class="chart-legend clearfix">
                      <li><i class="far fa-circle text-info"></i><a style="color: #000;" href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=1"> Scheduled</a></li>
                      <li><i class="far fa-circle text-warning"></i><a style="color: #000;" href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=2"> In Progress</a></li>
                      <li><i class="far fa-circle text-success"></i><a style="color: #000;" href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=3"> Completed</a></li>
                      <li><i class="far fa-circle text-danger"></i><a style="color: #000;" href="<?php echo BASE_URL ?>mac/rec/SchlInfo?search=4"> Overdue</a></li>
                      
                    </ul>
                  </div>
                  <!-- /.col -->
                </div>
                <!-- /.row -->
              </div>
           
              <!-- /.footer -->
            </div>







        </div>
          
            <!-- /.card -->
            
            <!-- /.row -->

            <!-- TABLE: LATEST ORDERS -->
           
            <!-- /.card -->
          </div>

          
          <!-- /.col -->

          
            <!-- /.info-box -->

            
            <!-- /.card -->

            <!-- PRODUCT LIST -->
            
            <!-- /.card -->
          </div>
          <!-- /.col -->
        
        <!-- /.row -->
      <!--/. container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <script src="<?php echo LAYOUT_PLUG_PATH; ?>Flot/jquery.flot.js"></script>
  <script src="<?php echo LAYOUT_PLUG_PATH; ?>Flot/jquery.flot.pie.js"></script>
 
  <script>
$(document).ready( function() {
    $("#load_home").on("click", function() {
        $("#content").load("<?php echo base_url().'mac/rec/recInfo'; ?>");
    });

       

       var data = <?php echo $meetres; ?>;

        var options = {
            series: {
                pie: {show: true}
            },
            legend: {
                show: false
            },
            grid: {clickable: true}
        };
        $.plot($("#locmeeting"), data, options);

       // $("#locmeeting").bind("plotclick", function (event, pos, item) {
            //alert(item.series);
            //console.log(JSON.stringify(item.series.url))
       // });

        $('#locmeeting').bind("plotclick", function(event,pos,obj) {
  window.location.replace(data[obj.seriesIndex].url);
});





});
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
          data: <?php echo json_encode($programpiedata) ;?>,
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
      type: 'doughnut',
      data: pieDatas,
      options: pieOptions      
    })
    
   
});
</script>
