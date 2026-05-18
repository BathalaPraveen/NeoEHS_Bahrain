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
.info-box{

box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset !important;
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

     a#test {
    color: #ffffff !important;
}
  
    
</style>
<link rel="stylesheet" href="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar/lib/main.min.css">
  <link rel="stylesheet" href="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar-daygrid/main.min.css">
  <link rel="stylesheet" href="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar-timegrid/main.min.css">
  <link rel="stylesheet" href="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar-bootstrap/main.min.css">
  <script src="<?php echo LAYOUT_PLUG_PATH; ?>fullcalendar/lib/main.min.js"></script>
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
        url: 'dashboard/Dashboard/getCalendarInfo',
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


  $completePTWCountInc = postData($inciCounts,'newIncident');
  $activePTWCountInc = postData($inciCounts,'invPenptwcount');
  $pendingPTWCountInc = postData($inciCounts,'invCls');
  
 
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

      <div class="card">
         <div class="card-body">

          <div class="row">
          <div class="col-12 col-sm-6 col-md-6">
            <div>
              <label>Terminal:</label>
                <?php
                $eLoctdata = [
                    'class' => 'form-control select2',
                    'id' => 'location',
                    'checkSelect' => 'select2',
                    'onchange' => 'getAjaxLocation(this.value)',
                ];
                echo form_dropdown('pro[REC_TER_ID]', $locationDetails, $editTerminalId, $eLoctdata);
                ?>
             
                
               
              
            </div>
            <!-- /.info-box -->
          </div>
           <div class="col-12 col-sm-6 col-md-6">
            <div>
              <label>Location:</label>
                <?php

                  $eSpecificdata = [
                      'class' => 'form-control select2',
                      'id' => 'specific_loc',
                      'checkSelect' => 'select2',
                  ];

                  echo form_dropdown('pro[REC_SPEC_LOC_ID]', $getSpecLocInfo, $editSpecificLocationId, $eSpecificdata);
                  ?>
             
            
          </div>
            <!-- /.info-box -->
          </div>
        </div>
        <div class="row" style='margin-top: 20px ;'>
          <div class="col-12 col-sm-6 col-md-3">
             <div class="info-box mb-3 " style="background-image: linear-gradient(#ffc107, #e1e190);">

              <div class="info-box-content">
                <span class="info-box-text" style="font-weight: bold;color: #000;" >HSSE Inspections</span>
                <span class="info-box-number" > <a id='test' href="<?php echo BASE_URL ?>inspection/inspectionlist"><?php echo ($inspecCountDisplay != "" ? $inspecCountDisplay : 0) ?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3" style="background-image: linear-gradient(#28a745, #5ed378);">

              <div class="info-box-content">
                <span class="info-box-text" style="font-weight: bold;color: #000;">HIRARC</span>
                <span class="info-box-number"><a id='test' href="<?php echo BASE_URL ?>hirarc/hirarc"><?php echo ($HirarcCount != "" ? $HirarcCount : 0) ?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->

          <!-- fix for small devices only -->
          <div class="clearfix hidden-md-up"></div>

          <div class="col-12 col-sm-6 col-md-3">
             <div class="info-box mb-3" style="background-image: linear-gradient(#dc3545, #d97c85);">
              <div class="info-box-content">
                <span class="info-box-text" style="font-weight: bold;color: #000;">ATAR</span>
                <span class="info-box-number"><a id='test' href="<?php echo BASE_URL ?>atar/usee/useeInfo"><?php echo ($AtarCountDisplay != "" ? $AtarCountDisplay : 0) ?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3" style="background-image: linear-gradient(#17a2b8, #9ebccd);">
              <div class="info-box-content">
                <span class="info-box-text" style="font-weight: bold;color: #000;">Incident</span> 
                <span class="info-box-number"><a id='test' href="<?php echo BASE_URL ?>incident"><?php  echo ($incidentCount != "" ? $incidentCount : "0") ?></a></span>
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
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1" style="background-image: linear-gradient(#17a2b8, #9ebccd);"></span>

              <div class="info-box-content">
                <span class="info-box-text">Active  <br/> PTWs</span>
               
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=1"><?php echo $activePTWCount;?></a></span> -->

                <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/normalList"><?php echo $activePTWCount;?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>

            <!-- /.info-box -->
           <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1" style="background-image: linear-gradient(#dc3545, #d97c85);"></span>

              <div class="info-box-content">
                <span class="info-box-text">Completed  <br/> PTWs</span>
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=2"><?php echo $completePTWCount;?></a></span> -->

                <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/normalList"><?php echo $completePTWCount;?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>

            <!-- /.info-box -->
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1" style="background-image: linear-gradient(#28a745, #5ed378);"></span>

              <div class="info-box-content">
                <span class="info-box-text">Pending   <br/> PTWs</span>
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=3"><?php echo $pendingPTWCount;?></a></span> -->

                <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/normalList"><?php echo $pendingPTWCount;?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
             <div class="info-box mb-3">
              <span class="info-box-icon bg-warning elevation-1" style="background-image: linear-gradient(#ffc107, #e1e190);"></span>

              <div class="info-box-content">
                <span class="info-box-text">PTW Stoppage  / <br/> Stop Work Order</span>
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=4"><?php echo $stopPTWCount;?></a></span> -->
                
                <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/normalList"><?php echo $stopPTWCount;?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>




            <div class="info-box" >
              <span class="info-box-icon bg-info elevation-1" style="background-image: linear-gradient(#17a2b8, #9ebccd);"></span>

              <div class="info-box-content">
                <span class="info-box-text">New Incident</span>
               
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=1"><?php echo $activePTWCount;?></a></span> -->

                <span class="info-box-number"><a href="<?php echo BASE_URL ?>incident?search=1"><?php echo ($completePTWCountInc != "" ? $completePTWCountInc : 0) ?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>


            <div class="info-box mb-3" >
              <span class="info-box-icon bg-warning elevation-1" style="background-image: linear-gradient(#ffc107, #e1e190);"></span>

              <div class="info-box-content">
                <span class="info-box-text">Investigation Pending</span>
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=4"><?php echo $stopPTWCount;?></a></span> -->
                
                <span class="info-box-number"><a href="<?php echo BASE_URL ?>incident?search=5"><?php echo ($activePTWCountInc != "" ? $activePTWCountInc : 0) ?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>


             <div class="info-box mb-3"  >
              <span class="info-box-icon bg-success elevation-1" style="background-image: linear-gradient(#28a745, #5ed378);"></span>

              <div class="info-box-content">
                <span class="info-box-text">Approved and Investigation Closed</span>
                <!-- <span class="info-box-number"><a href="<?php echo BASE_URL ?>ptw/permit/permitList?search=3"><?php echo $pendingPTWCount;?></a></span> -->

                <span class="info-box-number"><a href="<?php echo BASE_URL ?>incident?search=12"><?php echo $pendingPTWCountInc;?></a></span>
              </div>
              <!-- /.info-box-content -->
            </div>










            
          </div>
          
            <!-- /.card -->
            
            <!-- /.row -->

            <!-- TABLE: LATEST ORDERS -->
           
            <!-- /.card -->
          </div>

          <div class="row">
            <div class="col-md-6"><a href="<?php echo BASE_URL ?>atar/usee/useeInfo">
                <?php
                $aData = [
                    'atarCountdata'=>$atarCountdata
                ];
               
                ?>
            <?php $this->load->view('dashboard/atar_count',$aData); ?>
            <!-- /.card -->
           </a></div>





           <div class="col-md-6">
           
                 
                 <?php
                $aData = [
                    'meetres'=>$meetres
                ];
               
                ?>
            <?php $this->load->view('dashboard/mach_count',$meetres); ?>
               
        </div>
            
       </div>




        <div class="row">
            <div class="col-md-6">


              <?php
                $aData = [
                    'programpiedatas'=>$programpiedatas
                ];
               
                ?>
            <?php $this->load->view('dashboard/main_count',$programpiedatas); ?>
 
            </div>


            <div class="col-md-6">

              <?php
                $aData = [
                    'programpiedata'=>$programpiedata
                ];
               
                ?>
            <?php $this->load->view('dashboard/pie_count',$programpiedata); ?>


              
 
            </div>
            
       </div>


       <div class="row">
            <div class="col-md-12"><a href="<?php echo BASE_URL ?>incident">
                <?php
                $aData = [
                    'atarCountdata'=>$atarCountdata
                ];
               
                ?>
            <?php $this->load->view('dashboard/incident_count',$aData); ?>
            <!-- /.card -->
           </a></div>
            
       </div>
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
 function getAjaxLocation(id) {
         //alert(id);
        var url = "<?php echo BASE_URL('common/getAjaxLocation') ?>";
        var data = {terminalID: id, '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'}
        $.ajax({
            dataType: 'json',
            data: 'ajax',
            method: 'post',
            data: data,
            url: url,
            success: function (resp) {
                $("#specific_loc").html(resp.loctdatas)
            }
        });

    }



</script>




