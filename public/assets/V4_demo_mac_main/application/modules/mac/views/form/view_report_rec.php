

<?php
$cntrID = postData($editData, 'REC_AUTO_ID', 0);
$REC_ID = postData($editData,'REC_ID');
$REC_NAME = postData($editData,'REC_NAME');
$REC_MOD_NAME = postData($editData,'REC_MOD_NAME');
$REC_MOD_NUM = postData($editData,'REC_MOD_NUM');
$REC_LOC_NAME = postData($editData,'REC_LOC_NAME');
$SPECIFIC_LOC_NAME = postData($editData,'SPECIFIC_LOC_NAME');
$TERMINAL_NAME = postData($editData,'TERMINAL_NAME');
$REC_MANU_NAME = postData($editData,'REC_MANU_NAME');
$sup_name = postData($editData,'sup_name');
$REC_WAR = postData($editData,'REC_WAR');

$REC_WAR_TYPE = postData($editData,'REC_WAR_TYPE');

if($REC_WAR_TYPE == '1'){
    $alertType = 'Days';

}else if($REC_WAR_TYPE == '2'){
    $alertType = 'Week';

}else if($REC_WAR_TYPE == '3'){
    $alertType = 'Month';

}else{
    $alertType = 'Year';

}





if($MAIN_ALERT_FORMAT == '1'){
 $alertFrm = 'E-mail';

}else {
 $alertFrm = 'SMS';

}

if($editData->REC_EXP_DATE != ''){
$InsuDate = date('d-m-Y',strtotime($editData->REC_EXP_DATE));
}else{
   $InsuDate = ''; 
}

if($editData->REC_REC_DATE != ''){
$manuDate = date('d-m-Y',strtotime($editData->REC_REC_DATE));
}else{
   $manuDate = ''; 
}

if($editData->PROCURED_DATE != ''){
$procuDate = date('d-m-Y',strtotime($editData->PROCURED_DATE));
}else{
   $procuDate = ''; 
}

if($editData->COMMISSIONED_DATE != ''){
$commDate = date('d-m-Y',strtotime($editData->COMMISSIONED_DATE));
}else{
   $commDate = ''; 
}

$MAIN_ALERT_INTERVEL = postData($editData,'MAIN_ALERT_INTERVEL');

if($emplCertStatus == 1){
    $finStatus = 'Valid';
}else{
    $finStatus = 'Expired';
}

$REC_DESC = postData($editData,'REC_DESC');

?>
<style>
.emplBorder{
        background-color: #007bff;
    }
</style>
<div class="wrapper">


    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">


        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">

                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">


                        <!-- general form elements -->
                        <div class="card card-headprimary">

                            <div class="card-header">
                                <h4 class="card-title">Spare Part Details</h4>
                                <a href="<?php echo BASE_URL('mac/rec/SchlInfo') ?>" class="btn btn-sm btn-primary float-right locatnTyptarget" ><i class="fa fa-arrow-left"></i> Back</a>
                            </div>


                            <div class="card-body">

                                 <?php 
                             if(!empty($cntrID)){
                                 echo form_open_multipart('mac/rec/saveViewSchl/'. encryptval($cntrID) , 'class="form-horizontal" id="company-profile" novalidate'); 
                             }else{
                                 echo form_open_multipart('mac/rec/saveViewSchl/' , 'class="form-horizontal" id="company-profile" novalidate'); 
                             }
                               
                                
                                ?>


                                <div class="invoice p-3 mb-3">
                                    <div class="card-header emplBorder" >
                                        <h3 class="card-title" style="color: #ffff;">Machine Details</h3>
                                    </div>
                                    <div class="row">


                                        <div class="col-12 table-responsive">
                                            <table class="table table-striped" style="">
                                                <tbody>
                                                    <tr>
                                                        <td width="23%"><b>Machine ID</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $REC_ID; ?></td>
                                                        <td width="23%"><b>Machine Name</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $REC_NAME; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="23%"><b>Model Name</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $REC_MOD_NAME; ?></td>
                                                        <td width="23%"><b>Machine No</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $REC_MOD_NUM; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="23%"><b>Terminal </b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $TERMINAL_NAME; ?></td>
                                                        <td width="23%"><b>Specific Location</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $SPECIFIC_LOC_NAME; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="23%"><b>Location</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $REC_LOC_NAME; ?></td>
                                                        <td width="23%"><b>Manufacturer Name</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $REC_MANU_NAME; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width=""><b>Manufacturing Date</b></td>
                                                        <td>:</td>
                                                        <td width=""><?php echo $manuDate; ?></td>
                                                        <td width=""><b>Insurance Date</b></td>
                                                        <td>:</td>
                                                        <td width=""><?php echo $InsuDate; ?></td>  
                                                    </tr>
                                                    <tr>
                                                        <td width=""><b>Description</b></td>
                                                        <td>:</td>
                                                        <td width=""><?php echo $REC_DESC; ?></td>
                                                       
                                                    </tr>
                                                    
                                                 
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>


                                 <div class="invoice p-3 mb-3">
                                    <div class="card-header emplBorder" >
                                        <h3 class="card-title" style="color: #ffff;">Purchase Details</h3>
                                    </div>
                                    <div class="row">


                                        <div class="col-12 table-responsive">
                                            <table class="table table-striped" style="">
                                                <tbody>
                                                    <tr>
                                                        <td width="23%"><b>Supplier Name</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $sup_name; ?></td>
                                                        <td width="23%"><b>Procured Date</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $procuDate; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="23%"><b>Commissioned Date</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $commDate; ?></td>
                                                        <td width="23%"><b>Warrenty Period</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $REC_WAR; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="23%"><b>Warrenty Type</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $REC_WAR_TYPE; ?></td> 
                                                     </tr>
                                                   
                                                    
                                                 
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>


                                 <div class="invoice p-3 mb-3">
                                    <div class="card-header emplBorder" >
                                        <h3 class="card-title" style="color:#ffff;text-align:center;">Photo Details</h3>
                                    </div>
                                    <div class="row">


                                        <div class="col-12 table-responsive">
                                            <table class="table table-striped">

                                                <thead style="background: #94960ae0;font-weight: bold;color:#ffff;text-align:center;">
                                                    <tr>
                                                        <td style="width:40%">Photo</td>
                                                    </tr>
                                                </thead>

                                            </table>
                                            <table class="table table-striped" style="width:100%;text-align:center;">
                                                
                                                
                                                <?php
                                                $i = 1;
                                                $checkData='';
//                                                echo "<pre>";
//                                                print_R($getOthercertdet);
//                                                exit;
                                                if(isset($getOthercertdet) && !empty($getOthercertdet)){
                                                foreach ($getOthercertdet as $insDKey => $InsData) {
                                                     $fileExtn = postData($InsData,'REC_FILE_EXT');
                                                   $bfrKeyval = $insDKey-1;
                                                  
                                                    ?>
                                                <tbody>
                                                   
                                                        <tr>
                                                            <?php if($InsData->REC_FILENAME != ''){ ?>
                                                            <td style="width:40%">
                                                                 <?php if($fileExtn != '.pdf'){ ?>
                                                                <img src="<?php echo BASE_URL.$InsData->REC_FILE_PATH.''.$InsData->REC_FILENAME; ?>" style="height:15%;width: 30%;" alt="<?php echo $InsData->REC_FILENAME; ?>">
                                                                <?php }else{ ?>
                                                                <a href="<?php echo BASE_URL.$InsData->REC_FILE_PATH.''.$InsData->REC_FILENAME; ?>" target="blank"><?php echo $InsData->REC_FILENAME; ?></a>
                                                                <?php } ?>
                                                                
                                                            </td>
                                                           <?php }else{ ?>
                                                            <td style="width:40%"> - </td>
                                                           <?php } ?>
                                                        </tr>
                                                        </tbody>
                                                    
                                                <?php }}else{ ?>
                                                       <tr> <td  colspan="4">No data Available<td> </tr>
                                                <?php } ?>
                                                           
                                            </table>
                                        </div>
                                    </div>
                                </div>



                                  <div class="invoice p-3 mb-3">
                                    <div class="card-header emplBorder" >
                                        <h3 class="card-title" style="color:#ffff;text-align:center;">Scheduled Details</h3>
                                    </div>
                                    <div class="row">


                                        <div class="col-12 table-responsive">
                                            <table class="table table-bordered table-striped">

                                                <thead style="background: #94960ae0;font-weight: bold;color:#ffff;text-align:center;">
                                                    <tr>
                                                        <td style="width:10%">SNo</td>
                                                        <td style="width:10%">Scheduled Id</td>
                                                        <td style="width:20%">Engineer Name</td>
                                                        <td style="width:10%">Maintenance Date</td>
                                                        <td style="width:20%">Maintenance Type</td>
                                                        <td style="width:10%">Status</td>
                                                        <td style="width:20%">Spare Parts</td>
                                                    </tr>
                                                </thead>

                                            </table>
                                            <table class="table table-striped" style="width:100%;text-align:center;">
                                                
                                                
                                                <?php
                                                $i = 1;
                                                $checkData='';
//                                                echo "<pre>";
//                                                print_R($getOthercertdet);
//                                                exit;
                                                if(isset($getSchldetails) && !empty($getSchldetails)){
                                                foreach ($getSchldetails as $insDKey => $InsData) {

                                                    $MAIN_MAIN_DATE = date('d-m-Y',strtotime($InsData->MAIN_MAIN_DATE));

                                                    if($InsData->REC_MAIN_STATUS == '1') {
                                                        $REC_MAIN_STATUS = 'Scheduled';

                                                     }else if($InsData->REC_MAIN_STATUS == '2'){
                                                        $REC_MAIN_STATUS = 'In Progress';

                                                     }else if($InsData->REC_MAIN_STATUS == '3'){
                                                        $REC_MAIN_STATUS = 'Completed';

                                                     }else {
                                                        $REC_MAIN_STATUS = 'Overdue';

                                                     }
                                                    ?>
                                                <tbody>
                                                   
                                                        <tr>
                                                            <td style="width:10%"><?php echo $i++; ?></td>
                                                            <td style="width:10%"> <?php echo $InsData->MAIN_ID; ?> </td>
                                                            <td style="width:20%"><?php echo $InsData->EMP_NAME; ?> </td>
                                                            <td style="width:10%"><?php echo $MAIN_MAIN_DATE; ?> </td>
                                                            <td style="width:20%"><?php echo $InsData->INSP_CHECK_TYP_NAME; ?> </td>
                                                            <td style="width:10%"> <?php echo $REC_MAIN_STATUS; ?></td>
                                                            <td style="width:20%"> <?php echo $InsData->INSP_SPARE_TYP_NAME; ?></td>



                                                              
                                                        </tr>
                                                        </tbody>
                                                    
                                                <?php }}else{ ?>
                                                       <tr> <td  colspan="4">No data Available<td> </tr>
                                                <?php } ?>
                                                           
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                
                                
                
                        </div>

                        <!-- /.card -->

                    </div>
                    <!--/.col (left) -->

                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

</div>
<!-- ./wrapper -->

<script type="text/javascript">
                            $(document).ready(function(){  

                                var spareItems = '<?php echo $REC_MAIN_STATUS; ?>';
                                if(spareItems !=''){
                                   $('#MAIN_SPARE').attr('style','pointer-events: none;');
                                }
           
     
        $.validator.addMethod('alphanumeric', function (value) {
            return /^[A-Za-z0-9/,.  ]*$/.test(value);
        }, "Please Enter valid Alphanumeric characters with allowed special charters are /,.");
        $.validator.addMethod('accept_address', function (value) {
            return /^[a-zA-Z0-9\/\\n\s,.'-_*()+&^$#@!% ]{1,}$/.test(value);
        }, "Please Enter a valid address");

        $.validator.addClassRules("atarfile", {
            accept: "pdf,png|jpe?g|gif",
            required: false,
            filesize: true
        });

        $("#company-profile").validate({
            ignore: [],
            success: function (error) {
                error.removeClass("error");
                error.addClass("d-none");
            },
            rules: {

                "MAIN_SPARE[]": {
                    required: true,
                },
                "pro[REC_MAIN_STATUS]": {
                    required: true,
                },
                
            },
            messages: {
                "pro[MAIN_SPARE]": {
                    required: "Spare List is required"
                },
                "pro[REC_MAIN_STATUS]": {
                    required: "Status is required"
                },
               
            },
            errorPlacement: function (error, element) {

                if (element.attr('checkSelect') == 'select2') {
                    error.insertAfter(element.next('.select2-container'));
                } else {
                    error.insertAfter(element);
                    element.closest(".imgGroup").last().append(error);
                }
            },
            submitHandler: function (form) {
                swal({
                    title: "Please wait..",
                    imageUrl: loadingImg,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
                form.submit();
            }

        });

   
      
 
        
       
        
    });
</script>



