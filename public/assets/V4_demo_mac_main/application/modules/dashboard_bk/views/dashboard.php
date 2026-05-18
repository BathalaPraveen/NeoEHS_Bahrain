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
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    <?php// echo $calendarInfo; ?>
       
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
    
      //events: <?php //echo $calendarInfo; ?>,

      eventSources: [

      {
        url: 'dashboard/Calendar/getCalendarInfo',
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
  <?php 
  $completePTWCount = postData($ptwCounts,'completeptwcount');
  $activePTWCount = postData($ptwCounts,'activeptwcount');
  $pendingPTWCount = postData($ptwCounts,'pendingptwcount');
  $stopPTWCount = postData($ptwCounts,'stopptwcount');
  $HirarcCount = postData($hirarcCounts,'totalhirarccount');
   $AtarCountDisplay = postData($AtarCountDisplaydata,'atar_count');
   $inspecCountDisplay = postData($totalInspeccount,'inspec_count');
  //echo '<pre>';print_r($incidentCount);exit;
  ?>
  <div class="content-wrapper">
   

    <!-- Main content -->
     <section class="content">
      <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
                <div class="card">
                    
                    <div class="card-body">
                        <div id="" style="width: 100%; height: 100%;">
                   
                            <div id="dashslider" class="carousel slide" data-ride="carousel">

                                <!-- Indicators -->
                                
                                <ol class="carousel-indicators">
                                    <?php
                                        $j = 0; 
                                        if(isset($sliderData) && $sliderData != FALSE){
                                         foreach($sliderData as $photo){
                                             $j++; 
                                             $activeTag = ($j ==1) ? "active" : "";
                                             $k = $j-1;
                                    ?>
                                  <li data-target="#dashslider" data-slide-to="<?php echo $k; ?>" class="<?php echo $activeTag; ?>"></li>
                               
                                      <?php  }
                                        }
                                    ?> 
                                </ol>

                                <!-- The slideshow -->
                                <div class="carousel-inner">
                                    <?php 
                                        $i = 0;  
                                        if(isset($sliderData) && $sliderData != FALSE){
                                            
                                        foreach($sliderData as $key=>$photo){
                                            $i++;
                                            $imagepath = BASE_URL.$photo->SLI_FILE_PATH.$photo->SLI_FILENAME;
                                          
//  print_r($photo);exit;
                                            $activeImg = ($i ==1) ? "active" : "";
                                           
                                        ?>
                                  <div class="carousel-item <?php echo $activeImg ; ?>">
                                    <img src="<?php echo $imagepath; ?>" alt="Los Angeles" width="100%" >
                                  </div>
                                  
                                    <?php                           
                                        }
                                        }
        ?>
                                </div>

                                <!-- Left and right controls -->
                                <a class="carousel-control-prev" href="#dashslider" data-slide="prev">
                                  <span class="carousel-control-prev-icon"></span>
                                </a>
                                <a class="carousel-control-next" href="#dashslider" data-slide="next">
                                  <span class="carousel-control-next-icon"></span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
          </div>
            
        </div>
        <!-- Info boxes -->
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"></span>

              <div class="info-box-content">
                <span class="info-box-text">Active  <br/> PTWs</span>
                <span class="info-box-number"><?php echo $activePTWCount;?></span>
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
                <span class="info-box-text">Completed  <br/> PTWs</span>
                <span class="info-box-number"><?php echo $completePTWCount;?></span>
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
                <span class="info-box-text">Pending   <br/> PTWs</span>
                <span class="info-box-number"><?php echo $pendingPTWCount;?></span>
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
                <span class="info-box-text">PTW Stoppage  / <br/> Stop Work Order</span>
                <span class="info-box-number"><?php echo $stopPTWCount;?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->

       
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
            <!-- Info Boxes Style 2 -->
            <div class="info-box mb-3 bg-warning">

              <div class="info-box-content">
                <span class="info-box-text" >HSSE Inspections</span>
                <span class="info-box-number" > <?php echo ($inspecCountDisplay != "" ? $inspecCountDisplay : 0) ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
            <div class="info-box mb-3 bg-success">

              <div class="info-box-content">
                <span class="info-box-text">HIRARC</span>
                <span class="info-box-number"><?php echo ($HirarcCount != "" ? $HirarcCount : 0) ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
            <div class="info-box mb-3 bg-danger">
              <div class="info-box-content">
                <span class="info-box-text">ATAR</span>
                <span class="info-box-number"><?php echo ($AtarCountDisplay != "" ? $AtarCountDisplay : 0) ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
            <div class="info-box mb-3 bg-info">
              <div class="info-box-content">
                <span class="info-box-text">Incident</span> 
                <span class="info-box-number"><?php  echo ($incidentCount != "" ? $incidentCount : 0) ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">HSSE Master Plan</h3>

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
                      <canvas id="pieChart" height="99" width="199" class="chartjs-render-monitor" style="display: block; width: 199px; height: 99px;"></canvas>
                    </div>
                    <!-- ./chart-responsive -->
                  </div>
                  <!-- /.col -->
                  <div class="col-md-11">
                    <ul class="chart-legend clearfix">
                      <li><i class="far fa-circle text-danger"></i> Program Overdue</li>
                      <li><i class="far fa-circle text-success"></i> Program Completed</li>
                      <li><i class="far fa-circle text-warning"></i> Program Postpone</li>
                      <li><i class="far fa-circle text-info"></i> Program Processing</li>
                      
                    </ul>
                  </div>
                  <!-- /.col -->
                </div>
                <!-- /.row -->
              </div>
              <!-- /.card-body -->
              <!-- <div class="card-footer bg-white p-0">
                <ul class="nav nav-pills flex-column">
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      United States of America
                      <span class="float-right text-danger">
                        <i class="fas fa-arrow-down text-sm"></i>
                        12%</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      India
                      <span class="float-right text-success">
                        <i class="fas fa-arrow-up text-sm"></i> 4%
                      </span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      China
                      <span class="float-right text-warning">
                        <i class="fas fa-arrow-left text-sm"></i> 0%
                      </span>
                    </a>
                  </li>
                </ul>
              </div> -->
              <!-- /.footer -->
            </div>
          </div>
          
            <!-- /.card -->
            
            <!-- /.row -->

            <!-- TABLE: LATEST ORDERS -->
           
            <!-- /.card -->
          </div>
        <div class="row">
            <div class="col-md-12">
                <?php
                $aData = [
                    'atarCountdata'=>$atarCountdata
                ];
               
                ?>
            <?php $this->load->view('dashboard/atar_count',$aData); ?>
            <!-- /.card -->
          </div>
            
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
