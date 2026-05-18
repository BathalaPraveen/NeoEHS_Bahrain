<?php
$logo = '<img src="' . PDF_IMG_PATH . 'company_logo/LOGO-LUMUT-PORTju.png" style="float:right;width:150px;height:100px;">';
$logo1 = '<img src="' . PDF_IMG_PATH . 'company_logo/LOGO-LUMUT-PORTju.png" style="float:right;width:200px;height:35px;">';
?>


<html>
    <head>
        <style>
            .left_align{
                margin-top: 20px;
                text-align: left;
                margin-left: 20px;
            }
            .mtop{
                margin-top: 20px;
            }
            .mpadding{
                padding:0px !important;
            }
            .fbold{
                font-weight:bold;
            }
            .caps{
                text-transform: uppercase;
            }
            .texthide{
                display:none;
            }
            .line {
                width: 20%;
                margin-left: 0;
                border-top: 2px solid #de0124;
                margin-top: 0;
            }

            .timeline-header {
                background-color: #287ebd;
                color: white !important;
                font-weight: bold;
                text-transform: uppercase;
            }
            .finput
            {
                width: 250px; 
                height: 150px;
            }
            .theads{
                background-color:#c5dde8;
                color:white !important;
            }
            .incident{
                width: 30px;
                height: 30px;
                font-size: 15px;
                line-height: 30px;
                position: absolute;
                color: #666;
                background: #d2d6de;
                border-radius: 50%;
                text-align: center;
                left: 18px;
                top: 0;
            }
            .fbold{
                font-weight:bold;
            }
            .reason {
                padding: 5px;
                border: 3px solid red;
                margin-bottom: 10px;
                background-color: #FFB6C1;
            }
            .mtop-20{
                margin-top:20px !important;
            }
            .text-caps{
                text-transform: uppercase;
            }
            .tab{
                margin-top: 10px;
            }
            .panel-box-header{
                background-color:  #0095e5;
            }
            .panel-box-title{
                color: #FFF !important;
            }
            .parts{display: none;}
            p{
                font-size:1em;
                text-indent: -0.5em;
                padding-left: 0.5em;
            }
        </style>
        <style media="print">
            *{
                font-family:arial; color:#333; font-size:0.8em; line-height:15px;
            }
            @page {
                size: auto;
                margin-header: 0mm;
                margin-footer: 3mm;
                odd-header-name: html_myHeader1;
                even-header-name: html_myHeader2;
                odd-footer-name: html_myFooter1;
                even-footer-name: html_myFooter2;
            }

            @page noheader {
                odd-header-name: _blank;
                even-header-name: _blank;
                odd-footer-name: _blank;
                even-footer-name: _blank;
            }
            .full-width{
                width:100%;
            }
            
            .padding-5{
                padding:5px;
            }
            .innertable td{
                padding: 5px 10px 5px; 
            }
            
           
            .witness{
                margin-bottom: 20px;
            }
            .witness.even tr td {
                background: #8cc34b !important;
                color: #fff;
            }
            .witness.odd tr td{
                background: #009688 !important;
                color: #fff;
            }
            .table {
                width: 100%;
                max-width: 100%;
                /*margin-bottom: 20px;*/
            }
            .bg-light-blue-active{
                background-color: #357ca5 !important;
            }
            .pull-right{
                text-align:right;
            }
            .innertable{
                margin-bottom: 10px;
            }
            h3{
                font-size:0.9em;
                font-weight:bold;
            }
            .box td{
                padding: 30px;
            }

            p{
                font-size:0.9em;
                text-indent: -0.5em;
                padding-left: 0.5em;
            }
            .subTypclass{
                padding:20px;
            }

        </style>
    </head>    
    <body style="font-family:'arial';">        
    <htmlpageheader name="myHeader1" style="display:none">
        <table border="0" style="width:100%;border:0;padding: 3px;">
            <tr style="">
                <td border="0"  style="width:30%;float:left;text-align:left;"><?php echo $logo1; ?></td>
                <td border="0" align="left" style="width:70%;color:#000000;font-size: 18px;"><h3><?php echo $InspBasicDet->INSP_CHECK_TYP_NAME; ?></h3></td>

            </tr>                
        </table>

    </htmlpageheader>


    <htmlpagefooter name="myFooter1" style="display:none">
        <table width="100%">
            <tr>
                <td width="33%">
                    <span style="font-weight: bold;"><?php echo $InspBasicDet->INSP_UNIQUE_ID; ?></span>
                </td>
                <td width="33%" align="center" style="font-weight: bold; font-style: italic;">

                </td>
                <td width="33%" style="text-align: right;">
                    {PAGENO}/{nbpg}
                </td>
            </tr>
        </table>
    </htmlpagefooter>

    <htmlpagefooter name="myFooter2" style="display:none">
        <table width="100%">
            <tr>
                <td width="33%">My document</td>
                <td width="33%" align="center">{PAGENO}/{nbpg}</td>
                <td width="33%" style="text-align: right;">{PAGENO}/{nbpg}</td>
            </tr>
        </table>
    </htmlpagefooter>  
    <div class="box" style="border:1px solid #2837A2;border-radius:0px;">
        <div class="box-title" style="background:#005787;color:white;padding:0px 15px;">
            <h4 class="fbold panel-box-title" style="padding:0px;">Basic Details</h4>
        </div>

        <div class="box-body" style="padding:5px 0;">
            <h3 style="padding:6px 10px;background:#C7B307;color:white;margin:0 15px;">Inspection Details</h3>
            <table style="width:100%;padding-left: 10px;" class="full-width innertable">
                <tr>

                    <td style="width:15%"><h3>Inspection ID</h3></td>
                    <td style="width:30%"><p>: <?php echo $InspBasicDet->MON_INSP_ID; ?></p></td>  
                    <td style="width:15%">
                        <h3>Inspection Date</h3>
                    </td>
                    <td style="width:30%">
                        <p>: <?php echo date('d-m-Y', strtotime($InspBasicDet->MON_INSPECTION_DATE)); ?></p>
                    </td> 
                </tr>
                <tr>
                    <td>
                        <h3>Inspected By</h3> 
                    </td>
                    <td>
                        <p>:  <?php echo $InspBasicDet->EMP_NAME; ?></p>
                    </td>
                   <td><h3>Terminal</h3>

                    </td>
                    <td>
                        <p>: <?php echo postData($InspBasicDet, 'TERMINAL_NAME', ' -'); ?></p>
                    </td>

                </tr>
               
                <tr>
                    <td>
                        <h3>Specific Location</h3> 
                    </td>
                    <td>
                        <p>: <?php echo postData($InspBasicDet, 'SPECIFIC_LOC_NAME', ' -'); ?></p>
                    </td>
                    

                </tr>
               
            </table>
        </div>    
    </div> 

    <br><br>

    <div class="box" style="border:1px solid #2837A2;border-radius:0px;">
<!--        <div class="box-title" style="background:#005787;color:white;padding:0px 15px;">
            <h4 class="fbold panel-box-title" style="padding:0px;">CheckList Details</h4>
        </div>-->
    
        <div class="box-body" style="padding:5px 0;">
            
            <?php  
                                    if(isset($InspectionDet) && !empty($InspectionDet)){ 
                                        $i = 1;
                                        $checkData='';
                                         $finalMaxscore = 0;
                                        $finalGivenscore = 0;
                                        foreach ($InspectionDet as $insDKey => $InsData) {
                                           
                                                     $chkSubtypname = postData($InsData,'subTyp');
                                                     
                                                   
                                                  $chkSubtypdata = postData($InsData,'subTypdata');
                                                  $chkSubtypdataID = postData($InsData,'subTypdataID');
                                                  $expRadioSD = explode(",",$InsData->scoreValue);                   
                                                    $expRemark = explode(",",$InsData->remaRk); 
                                                  $chkImgdesc = postData($InsData,'quesDesc');
                                                  $chkImgPath = explode(",",$InsData->filePath);
                                                  $chkImgname = explode(",",$InsData->fileName);
                                                  
                                                   $expSubtypid = postData($editVal,'FK_MON_SUB_CAT_ID');                   
//                                           $inspUserstatval = postData($editVal,'INSP_USER_STATUS');                   
                                           
                                           $expinspDetid = explode(",",$editVal->inspDetID); 
                                                 
                                                  $expSubtypdataid = explode(",",$chkSubtypdataID);
                                                  $expSubtypdatadesc = explode("@",$chkSubtypdata);
                                                   
                                        ?>
            
            <table style="width:100%;padding-left: 10px;padding: 15px;" class="full-width innertable">
                 <?php   if($chkSubtypname != ''){ ?>
                <thead style="background: #94960ae0;font-weight: bold;color:#000000 !important;text-align:center;">
                    <tr style="background: #5a5a59 !important;">
                        <td style="width:7%;color:#ffff">S/No</td>
                        <td style="width:50%;color:#ffff" ><?php echo $chkSubtypname; ?></td>
                        <td style="width:10%;color:#ffff" colspan="3">MAX SCORE</td>
                        <td style="width:10%;color:#ffff;" >GIVEN SCORE</td>
                        <td style="width:30%;color:#ffff;" >COMMENTS</td>
                    </tr>
                  
                </thead>

            </table>
             <?php } ?>
            <table style="width:100%;padding-left: 10px;padding: 15px;border-spacing: 0;"  class="full-width innertable ">
                <tbody >
 <?php
                                               
                                                  $goodRadkey = 0;
                                                  $imgInd = 0;
                                                 
                                                   $calculateGivenscore = 0;
                                                  $calculateMaxscore = 0;
                                                  foreach($expSubtypdataid as $cdKey => $cdVal){
                                                     
                                                       $bfrKeyval = $cdKey+1;
                                                     $scoreZero = '';
                                                    $scoreOne = '';
                                                     $scoreTwo = '';
                                                     $scoreThree = '';
                                                     $scoreNA = '';
                                                     $scoreValue = '';
                                                     $attRemark = '';
                                                    $explgooPoorImg = false;
                                                    
                                                     $maximumScore = 3;
                                                     
//                                                     $explChkListfinal = explode("@",$expchkListid[$goodRadkey]);
                                                     $explFileimg = explode("@",$chkImgname[$goodRadkey]);
                                                     $explScore = explode("@",$expRadioSD[$goodRadkey]);
                                                     $explgooPoorRemark = explode("-",$expRemark[$goodRadkey]);
                                                   
                                                     
                                                       if(!empty($expRadioSD[$goodRadkey]) && ($explScore[1] == $cdVal)){
                                                          
                                                              if($explScore[0] == 0){
                                                                   $scoreValue = '0';
                                                                   
                                                              }
                                                              elseif($explScore[0] == 1){
                                                                   $scoreValue = 1;
                                                                  
                                                              }elseif($explScore[0] == 2){
                                                                  $scoreValue = 2;
                                                                 
                                                              }elseif($explScore[0] == 3){
                                                                  $scoreValue = 3;
                                                                 
                                                              }else{
                                                                   $scoreValue = 'NA';
                                                              }
//                                                         
                                                              if($explgooPoorRemark[0] != ''){
                                                                  $attRemark = $explgooPoorRemark[0];
                                                              }
                                                          $goodRadkey++;
                                                      }else{
                                                         $scoreValue = 3;
                                                      }
                                                      if($explFileimg[1] == $cdVal){
                                                          $finalImgdet = $expBfrimgpath[0].''.$explFileimg[0];
                                                          $imageAppend = true;
                                                      }else{
                                                          $finalImgdet = '';
                                                          $imageAppend = false;
                                                      }
                                                      
                                                      if($explChkListfinal[1] == $cdVal){
                                                          $checkListeditid = $explChkListfinal[0];
                                                         
                                                      }else{
                                                          $checkListeditid = '';
                                                        
                                                      }
                                                      
                                                       if($scoreValue != 'NA'){
                                                        $calculateGivenscore = $calculateGivenscore+$scoreValue;
                                                        $calculateMaxscore = $calculateMaxscore+$maximumScore;
                                                      }
//                                                   
                                                      ?>
                                                     
                                
                                <tr class="" style="">
                                    <td style="width:5%;border:1px solid #bfbfbd;"><?php echo $bfrKeyval; ?></td>
                                    <td style="width:50%;text-align: left;border:1px solid #bfbfbd;"><?php echo $expSubtypdatadesc[$cdKey] ?></td>
                                    <td style="width:10%;text-align: center;border:1px solid #bfbfbd;">
                                         <?php if($scoreValue == 'NA'){ 
                                                                    echo $scoreValue;
                                                                }else{ 
                                                                    echo 3;
                                                                } ?>
                                    </td>
                                    <td style="width:10%;text-align: center;border:1px solid #bfbfbd;"><?php echo $scoreValue; ?></td>
                                    <td style="width:30%;border:1px solid #bfbfbd;"><?php echo $attRemark; ?></td>
                                </tr>
                                <?php if ($explgooPoorImg) { ?>
                                    <tr style="background: #b1cbea;color:#000000;font-weight: bold;">
                                        <td style="width:50%;text-align: center;" colspan="2"> Image</td>
                                        <td style="width:55%;text-align: center;"  colspan="4"> Description</td>

                                    </tr>
                                    <tr>
                                        <td style="width:50%;border:1px solid #bfbfbd;" colspan="2"> 
                                                <img style="height: 150px;width: 250px;" src="<?php echo BASE_URL . $finalImgdet; ?>" >
                                         
                                        </td>
                                        <td style="width:55%;border:1px solid #bfbfbd;"  colspan="4"> <?php echo $finalImgdesc; ?></td>

                                    </tr>
                                    <?php
                                    $imgInd++;
                                }
                                ?>

                            <?php }
                             $finalMaxscore = $finalMaxscore+$calculateMaxscore;
                             $finalGivenscore = $finalGivenscore+$calculateGivenscore;
                            ?>
                            <tr>
                                <td></td>
                                <td><b>Total Points awarded:</b> </td>
                                <td><b><?php echo $calculateMaxscore; ?></b></td>
                                <td><b><?php echo $calculateGivenscore; ?></b></td>
                                <td></td>
                            </tr>

                </tbody>
            </table>
            <?php }
} ?>
            
             <?php 
                                $percentScore = ($finalGivenscore/$finalMaxscore)*100;
                                $finalPerscore = round($percentScore,0);
                                $perfStatus = monthlyInspperformanceClasify($finalPerscore);
                                ?>
                                <table class="table  table-bordered" style="width:100%;text-align:center;">
                                    <thead style="background: #d6eaef;">
                                        <tr>
                                            <th>Grand Total</th>
                                            <th>Max Score</th>
                                            <th>Score</th>
                                            <th>% Mark</th>
                                            <th>Performance Classification</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr style="background: <?php echo postData($perfStatus,'color');  ?>">
                                            <td>Total Points</td>
                                            <td><?php echo $finalMaxscore; ?></td>
                                            <td><?php echo $finalGivenscore; ?></td>
                                           
                                            <td><?php echo $finalPerscore; ?></td>
                                            <td><?php echo postData($perfStatus,'status');  ?></td>
                                           
                                        </tr>
                                        
                                    </tbody>
                                 </table>
            
<!--             <div class="row" style="margin-top:20px">
                                    <div class="col-md-12">
                                        <h4>PHOTO ATTACHMENTS</h4>
                                    </div>
                                </div>
                                
                                <div class="imgDiv">
                                <div class="row">
                                    <div class="col-md-6">
                                        <img src="<?php echo BASE_URL.'assets/images/modules/inspection/monthly/3f01ff8b2dde99f615232754832cb9ba.jpg' ?>" class="imgAppend">
                                        <span class="cmntSpan">eeeeeeeeeeeeeeeee</span>
                                    </div>
                                    <div class="col-md-6">
                                        <img src="<?php echo BASE_URL.'assets/images/modules/inspection/monthly/3f01ff8b2dde99f615232754832cb9ba.jpg' ?>" class="imgAppend">
                                         <span class="cmntSpan">eeeeeeeeeeeeeeeee</span>
                                    </div>
                                </div>
                                   
                                <div class="row">
                                    <div class="col-md-6">
                                        <img src="<?php echo BASE_URL.'assets/images/modules/inspection/monthly/3f01ff8b2dde99f615232754832cb9ba.jpg' ?>" class="imgAppend">
                                        <span class="cmntSpan">eeeeeeeeeeeeeeeee</span>
                                    </div>
                                    <div class="col-md-6">
                                        <img src="<?php echo BASE_URL.'assets/images/modules/inspection/monthly/3f01ff8b2dde99f615232754832cb9ba.jpg' ?>" class="imgAppend">
                                         <span class="cmntSpan">eeeeeeeeeeeeeeeee</span>
                                    </div>
                                </div>
                                </div>-->

        </div> 
   

    </div>  


</body>
</html>
