<?php
$logo = '<img src="' . PDF_IMG_PATH . 'company_logo/LOGO-LUMUT-PORTju.png" style="width:250px;height:75px;">';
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
           <tr style="" >
                <td border="0"  style="width:20%;float:left;text-align:left;"><?php echo $logo; ?></td>
                <td border="0"  style="width:70%;float:right;text-align:right;font-size: 24px;font-weight: bold">HSSE INSPECTION</td>


            </tr>
            <table  border="0" style="width:100%;border:0;border-top: 4px solid #000;">
             <tr>
                <td border="0"  style="width:30%;"></td>
                <td border="0"  style="width:70%;float:right;text-align:right;font-size: 12px;font-weight: bold"><?php echo $InspBasicDet->INSP_UNIQUE_ID;?></td>
            </tr>
        </table>
        </table>

    </htmlpageheader>
    
    <htmlpageheader name="myHeader2" style="display:none">
        <table border="0" style="width:100%;border:0;background-color: #FFF;padding-top:10px;padding-bottom:10px;">
            <tr style="" >
                <td border="0"  style="width:20%;float:left;text-align:left;"><?php echo $logo; ?></td>
                <td border="0"  style="width:70%;float:right;text-align:right;font-size: 24px;font-weight: bold">HSSE INSPECTION</td>


            </tr> 

        </table>
         <table  border="0" style="width:100%;border:0;border-top: 4px solid #000;">
             <tr>
                <td border="0"  style="width:30%;"></td>
                <td border="0"  style="width:70%;float:right;text-align:right;font-size: 12px;font-weight: bold"><?php echo $InspBasicDet->INSP_UNIQUE_ID;?></td>
            </tr>
        </table>

    </htmlpageheader>


    <htmlpagefooter name="myFooter1" style="display:none">
        <table width="100%" style="width:100%;border:0;background-color: #FFF;border-top: 4px solid #000;padding-top:10px;padding-bottom:10px;">
            <tr>
                <td width="33%">
                    <span style="font-style: italic;">{DATE d-m-Y}</span>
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
        <table width="100%" style="width:100%;border:0;background-color: #FFF;border-top: 4px solid #000;padding-top:10px;padding-bottom:10px;">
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
                    <td style="width:30%"><p>: <?php echo $InspBasicDet->INSP_ID; ?></p></td>  
                    <td style="width:15%">
                        <h3>Inspection Date</h3>
                    </td>
                    <td style="width:30%">
                        <p>: <?php echo date('d-m-Y', strtotime($InspBasicDet->INSPECTION_DATE)); ?></p>
                    </td> 
                </tr>
                <tr>
                    <td>
                        <h3>Inspected By</h3> 
                    </td>
                    <td>
                        <p>:  <?php echo $InspBasicDet->hsseName; ?></p>
                    </td>
                    <td>
                        <h3>Next Inspection Date</h3> 
                    </td>
                    <td>
                        <p>:  <?php echo date('d-m-Y', strtotime($InspBasicDet->NXT_INSP_DATE)); ?></p>
                    </td>



                </tr>
                <tr>
                    <td>
                        <h3>Model Name/No</h3> 
                    </td>
                    <td>
                        <p>:  <?php echo $InspBasicDet->INSP_MOD_NAME_NUM; ?></p>
                    </td>
                    <td><h3>Registration No</h3>

                    </td>
                    <td>
                        <p>: <?php echo postData($InspBasicDet, 'INSP_REG_NUMBER', ' -'); ?></p>
                    </td>

                </tr>

                <tr>
                    <td>
                        <h3>Driver/Operator Name</h3> 
                    </td>
                    <td>
                        <p>: <?php echo postData($InspBasicDet, 'INSP_DRIVER_OPT_NAME', ' -'); ?></p>
                    </td>
                    <td><h3>PMA/PMT No</h3>

                    </td>
                    <td>
                        <p>: <?php echo postData($InspBasicDet, 'INSP_PMA_PMT_NO', ' -'); ?></p>
                    </td>

                </tr>

                <tr>
                    <td>
                        <h3>PMA/PMT Due Date</h3> 
                    </td>
                    <td>
                        <p>:<?php echo date('d-m-Y', strtotime($InspBasicDet->INSP_PMA_PMT_DUE_DATE)); ?></p>
                    </td>
                    <td><h3>Certificate No</h3>

                    </td>
                    <td>
                        <p>: <?php echo postData($InspBasicDet, 'INSP_CERT_NUM', ' -'); ?></p>
                    </td>

                </tr>
                <tr>
                    <td>
                        <h3>Colour Code</h3> 
                    </td>
                    <td>
                        <p>: <?php echo postData($InspBasicDet, 'INSP_COLOUR_CODE_INS_TYPE', ' -'); ?></p>
                    </td>
                    <td><h3>Terminal</h3>

                    </td>
                    <td>
                        <p>: <?php echo postData($InspBasicDet, 'TERMINAL_NAME', ' -'); ?></p>
                    </td>

                </tr>
                <tr>
                    <td>
                        <h3>Department</h3> 
                    </td>
                    <td>
                        <p>: <?php echo postData($InspBasicDet, 'DEPT_NAME', ' -'); ?></p>
                    </td>
                </tr>
                <tr>
                    <td ><h3>Description</h3>

                    </td>
                    <td colspan="3">
                        <p>: <?php echo postData($InspBasicDet, 'INSP_DESC', ' -'); ?></p>
                    </td>

                </tr>

            </table>
        </div>    
    </div> 

    <br><br>

    <div class="box" style="border:1px solid #2837A2;border-radius:0px;">
        <div class="box-title" style="background:#005787;color:white;padding:0px 15px;">
            <h4 class="fbold panel-box-title" style="padding:0px;">CheckList Details</h4>
        </div>




        <div class="box-body" style="padding:5px 0;">
            <table style="width:100%;padding-left: 10px;padding: 15px;" class="full-width innertable">

                <thead style="background: #94960ae0;font-weight: bold;color:#000000 !important;text-align:center;">
                    <tr style="background: #5a5a59 !important;">
                        <td style="width:7%;color:#ffff">S/No</td>
                        <td style="width:40%;color:#ffff" >CHECK ITEMS</td>
                        <td style="width:30%;color:#ffff" colspan="3">RESULT</td>
                        <td style="width:30%;color:#ffff;" >REMARKS</td>

                    </tr>
                    <tr style="background: #5a5a59 !important;">
                        <td style="width:7%;color:#ffff !important;"></td>
                        <td style="width:40%;color:#ffff !important;"></td>
                        <td style="width:10%;color:#ffff !important;">GOOD</td>
                        <td style="width:10%;color:#ffff !important;">POOR</td>
                        <td style="width:10%;color:#ffff !important;">N/A</td>
                        <td style="width:30%"></td>
                    </tr>

                </thead>

            </table>

            <table style="width:100%;padding-left: 10px;padding: 15px;border-spacing: 0;"  class="full-width innertable ">
                <tbody >

                    <?php
                    $i = 1;
                    $checkData = '';
//                                                echo "<pre>";
//                                                print_R($InspectionDet);
//                                                exit;
                    if (isset($InspectionDet) && !empty($InspectionDet)) {

                        foreach ($InspectionDet as $insDKey => $InsData) {
                            $chkSubtypname = postData($InsData, 'subTyp');
                            if ($chkSubtypname != '') {
                                ?>
                                <tr style="background-color:#94960ae0 !important;border:none;" class="subTypclass">
                                    <td></td>
                                    <td colspan="4" style="color:#fff;text-align:center;"><b><?php echo $chkSubtypname ?></b></td>
                                    <td></td>
                                </tr>
                            <?php
                            }


                            $chkSubtypdata = postData($InsData, 'subTypdata');
                            $chkSubtypdataID = postData($InsData, 'subTypdataID');
                            $chkGoodpoorStat = postData($InsData, 'goodPoor');
                            $chkStatusremark = postData($InsData, 'remaRk');
                            $chkImgdesc = postData($InsData, 'quesDesc');
                            $chkImgPath = postData($InsData, 'filePath');
                            $chkImgname = postData($InsData, 'fileName');

                            $expSubtypdataid = explode(",", $chkSubtypdataID);
                            $expSubtypdatadesc = explode("@", $chkSubtypdata);
                            $expGPstatus = explode(",", $chkGoodpoorStat);
                            $expGPremark = explode(",", $chkStatusremark);
                            $expImagdesc = explode(",", $chkImgdesc);
                            $expImagname = explode(",", $chkImgname);

                            $cdIncr = 0;
                            $imgInd = 0;
                            foreach ($expSubtypdataid as $cdKey => $cdVal) {
                                $bfrKeyval = $cdKey + 1;
                                $goodChecked = '';
                                $poorChecked = '';
                                $naChecked = '';
                                $attRemark = '';
                                $explgooPoorImg = false;

                                $explgooPoor = explode("@", $expGPstatus[$cdIncr]);
                                $explgooPoorRemark = explode("@", $expGPremark[$cdIncr]);

                                if (!empty($expGPstatus[$cdIncr]) && ($explgooPoor[1] == $cdVal)) {

                                    if ($explgooPoor[0] == 1) {
//                                        $goodChecked = '<i class="fa fa-check" aria-hidden="true"></i>';
                                        $goodChecked = '✔';
                                    } elseif ($explgooPoor[0] == 2) {
                                        $poorChecked = '✔';
                                        $explgooPoorImg = true;
                                        $finalImgdesc = $expImagdesc[$cdIncr];
                                        $finalImgdesc = $expImagdesc[$cdIncr];
                                    } else {
                                        $naChecked = '✔';
                                    }
//                                                         
                                    if ($explgooPoorRemark[0] != '') {
                                        $attRemark = $explgooPoorRemark[0];
                                    }
                                    $cdIncr++;
                                } else {
                                    $goodChecked = '✔';
                                }
                                $finalImgdet = $chkImgPath . '' . $expImagname[$imgInd];
//                                                   
                                ?>


                                <tr class="" style="">
                                    <td style="width:5%;border:1px solid #bfbfbd;"><?php echo $bfrKeyval; ?></td>
                                    <td style="width:40%;text-align: left;border:1px solid #bfbfbd;"><?php echo $expSubtypdatadesc[$cdKey] ?></td>
                                    <td style="width:10%;text-align: center;border:1px solid #bfbfbd;"><?php echo $goodChecked; ?></td>
                                    <td style="width:10%;text-align: center;border:1px solid #bfbfbd;"><?php echo $poorChecked; ?></td>
                                    <td style="width:10%;text-align: center;border:1px solid #bfbfbd;"><?php echo $naChecked; ?></td>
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
                            ?>


    <?php }
} ?>
                </tbody>
            </table>

        </div> 
        <div class="row">
            <div class="col-md-12">
                <!--I have inspected and verified that this equipment is SAFE NOT SAFE for use.-->

            </div>
        </div>
        <div class="row " style='margin-left:20px;'>
            <div class="col-md-12">
                <label><b>NOTE : </b></label>
                <?php echo postData($InspBasicDet,'INSP_NOTE_DESC'); ?>
            </div>
        </div>
<!--        <div class="row " style='margin-left:20px;'>
           
                <table style="width:50%">
                    <tr><th>INSPECTED BY</th></tr>
                    <tr>
                    <tr>jhgkhjkhjk</tr>
                    <tr>jhgkhjkhjk</tr>
                    </tr>
                </table>
           
           
                <table style="width:50%">
                    <tr><th>INSPECTED BY</th></tr>
                    <tr>
                    <tr>jhgkhjkhjk</tr>
                    <tr>jhgkhjkhjk</tr>
                    </tr>
                </table>
            
        </div>-->

    </div>  


</body>
</html>
