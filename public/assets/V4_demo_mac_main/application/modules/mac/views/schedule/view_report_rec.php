

<?php
$cntrID = postData($editData, 'MAIN_AUTO_ID', 0);
$MAIN_ID = postData($editData,'MAIN_ID');
$REC_NAME = postData($editData,'REC_NAME');
$INSP_CHECK_TYP_NAME = postData($editData,'INSP_CHECK_TYP_NAME');
$EMP_NAME = postData($editData,'EMP_NAME');
$MAIN_ALERT_BFR = postData($editData,'MAIN_ALERT_BFR');
$EMP_NAME = postData($editData,'EMP_NAME');
$MAIN_ALERT_BFR_TYPE = postData($editData,'MAIN_ALERT_BFR_TYPE');
$REC_MAIN_STATUS = postData($editData,'REC_MAIN_STATUS');

if($MAIN_ALERT_BFR_TYPE == '1'){
    $alertType = 'Days';

}else if($MAIN_ALERT_BFR_TYPE == '2'){
    $alertType = 'Week';

}else if($MAIN_ALERT_BFR_TYPE == '3'){
    $alertType = 'Month';

}else{
    $alertType = 'Year';

}
$MAIN_ALERT_INTERVEL_TYPE = postData($editData,'MAIN_ALERT_INTERVEL_TYPE');

if($MAIN_ALERT_INTERVEL_TYPE == '1'){
    $alertIntr = 'Days';

}else if($MAIN_ALERT_INTERVEL_TYPE == '2'){
    $alertIntr = 'Week';

}else if($MAIN_ALERT_INTERVEL_TYPE == '3'){
    $alertIntr = 'Month';

}else{
    $alertIntr = 'Year';

}

$MAIN_ALERT_FORMAT = postData($editData,'MAIN_ALERT_FORMAT');

if($MAIN_ALERT_FORMAT == '1'){
 $alertFrm = 'E-mail';

}else {
 $alertFrm = 'SMS';

}

if($editData->MAIN_MAIN_DATE != ''){
$recdate = date('d-m-Y',strtotime($editData->MAIN_MAIN_DATE));
}else{
   $recdate = ''; 
}

$MAIN_ALERT_INTERVEL = postData($editData,'MAIN_ALERT_INTERVEL');

if($emplCertStatus == 1){
    $finStatus = 'Valid';
}else{
    $finStatus = 'Expired';
}

$MAIN_DESC = postData($editData,'MAIN_DESC');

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
                                        <h3 class="card-title" style="color: #ffff;">Basic Details</h3>
                                    </div>
                                    <div class="row">


                                        <div class="col-12 table-responsive">
                                            <table class="table table-striped" style="">
                                                <tbody>
                                                    <tr>
                                                        <td width="23%"><b>Schedule ID</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $MAIN_ID; ?></td>
                                                        <td width="23%"><b>Machine Name</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $REC_NAME; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="23%"><b>Maintenance Type</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $INSP_CHECK_TYP_NAME; ?></td>
                                                        <td width="23%"><b>Maintenance Date</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $recdate; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="23%"><b>Engineer Name</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $EMP_NAME; ?></td>
                                                        <td width="23%"><b>Alert Before</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $MAIN_ALERT_BFR; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width="23%"><b>Alert Before Type</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $alertType; ?></td>
                                                        <td width="23%"><b>Alert Interval</b></td>
                                                        <td>:</td>
                                                        <td width="23%"><?php echo $MAIN_ALERT_INTERVEL; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width=""><b>Alert Interval Type</b></td>
                                                        <td>:</td>
                                                        <td width=""><?php echo $alertIntr; ?></td>
                                                        <td width=""><b>Alert Format</b></td>
                                                        <td>:</td>
                                                        <td width=""><?php echo $alertFrm; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td width=""><b>Description</b></td>
                                                        <td>:</td>
                                                        <td width=""><?php echo $MAIN_DESC; ?></td>
                                                        <td width=""></td>
                                                        <td></td>
                                                        <td width=""></td>
                                                    </tr>
                                                    
                                                 
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                
                                
                
                                <div class="invoice p-3 mb-3">
                                    <div class="card-header emplBorder" >
                                        <h3 class="card-title" style="color:#ffff;text-align:center;">Spare Parts Details</h3>
                                    </div>

                                    <div class="panel-body col-md-12">

                                        <?php if($REC_MAIN_STATUS =='1'){ ?>

                                    <div class="row m-t-10 m-l-10">
                                       
                                        <div class="col-md-4">

                                            <label>Spare List <span class="error"> * </span></label>
                                            <?php 
                                                
                                                if(isset($editDept) && !empty($editDept)){
                                                 $editDeptId = explode(',',$editDept); 
                                                 
                                                }

                                                $eCoursdata = [ 
                                                    'class' => 'form-control select2',
                                                    'id' => 'MAIN_SPARE',
                                                    'checkSelect' => 'select2',
                                                    'name' => 'MAIN_SPARE[]',
                                                    'multiple' => 'multiple',
                                                ];
                                                echo form_dropdown('MAIN_SPARE[]', $dropSparename, $editDeptId, $eCoursdata);
                                                ?>
                                            <span class="error"><?php echo form_error('MAIN_SPARE[]') ?></span>

                                        </div>

                                        <div class="col-md-4">

                                            <label>Status <span class="error"> * </span></label>
                                            <?php
                                            $editStatinalId = postData($getProgramdatas, 'REC_MAIN_STATUS', $this->input->post('pro[REC_MAIN_STATUS]'));

                                            $eStatydata = [
                                                'class' => 'form-control select2',
                                                'id' => 'REC_MAIN_STATUS',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('pro[REC_MAIN_STATUS]', $ListOfstatus, $editStatinalId, $eStatydata);
                                            ?>
                                            <span class="error"><?php echo form_error('pro[REC_MAIN_STATUS]') ?></span>

                                        </div>

                                    </div>

                                    <div class="row m-t-10 m-l-10">


                                        <div class="col-sm-8">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label> Description </label>
                                                <?php
                                                $getprodesc = isset($getProgramdatas->MAIN_SPARE_DESC) && !empty($getProgramdatas->MAIN_SPARE_DESC) ? $getProgramdatas->MAIN_SPARE_DESC : set_value('pro[MAIN_SPARE_DESC]');
                                                $cAddr1data = array(
                                                    'name' => 'pro[MAIN_SPARE_DESC]',
                                                    'id' => 'MAIN_SPARE_DESC',
                                                    'placeholder' => 'Enter Description',
                                                    'class' => 'form-control',
                                                    'value' => $getprodesc,
                                                    'rows' => 4,
                                                    'cols' => 4,
                                                    'autocomplete' => 'off'
                                                );
                                                echo form_textarea($cAddr1data);
                                                ?>
                                                <span class="error"><?php echo form_error('pro[MAIN_SPARE_DESC]') ?></span>
                                            </div>
                                        </div>

                                       
                                    </div>


                                    <div class="form-group m-t-10" style="text-align: center;">
                                    <div class="col-sm-offset-2 col-sm-10"> 

                                        <?php
                                        $data = array('id' => 'submit', 'type' => 'submit', 'content' => '<i class="fa fa-floppy-o" aria-hidden="true"></i> SUBMIT', 'class' => 'btn btn-primary');
                                        echo form_button($data);
                                        ?>
                                    </div>
                                </div>

                            <?php } else { ?>

                                <div class="row m-t-10 m-l-10">
                                       
                                         <div class="col-md-4">

                                            <label>Spare List </label>

                                            <?php 

                                              $spareItem = postData($editData, 'MAIN_SPARE');
                                                
                                                if(isset($spareItem) && !empty($spareItem)){
                                                 $editDeptId = explode(',',$spareItem); 
                                                 
                                                }

                                                $eCoursdata = [ 
                                                    'class' => 'form-control select2',
                                                    'id' => 'MAIN_SPARE',
                                                    'checkSelect' => 'select2',
                                                    'name' => 'MAIN_SPARE[]',
                                                    'multiple' => 'multiple',
                                                    'readonly' => true,
                                                ];
                                                echo form_dropdown('MAIN_SPARE[]', $dropSparename, $editDeptId, $eCoursdata);
                                                ?>

                                            <span class="error"><?php echo form_error('MAIN_SPARE[]') ?></span>

                                        </div>



                                        <div class="col-md-4">

                                            <label>Status </label>
                                            <?php
                                            $editStatinalId = postData($editData, 'REC_MAIN_STATUS');

                                            if($editStatinalId == '2'){
                                               $stsMn = 'In Progress';
                                            }else {
                                               $stsMn = 'Completed';
                                            }

                                             $eStatydata = [
                                                'name' => 'pro[REC_MAIN_STATUS]',
                                                'class' => 'form-control',
                                                'value' => $stsMn,
                                                'autocomplete' => 'off',
                                                'readonly' => TRUE
                                            ];
                                            echo form_input($eStatydata);

                                            ?>
                                            <span class="error"><?php echo form_error('pro[REC_MAIN_STATUS]') ?></span>

                                        </div>

                                    </div>

                                    <div class="row m-t-10 m-l-10">


                                        <div class="col-sm-8">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label> Description </label>
                                                <?php
                                                $getprodesc = postData($editData, 'MAIN_SPARE_DESC');

                                                $cAddr1data = array(
                                                    'name' => 'pro[MAIN_SPARE_DESC]',
                                                    'id' => 'MAIN_SPARE_DESC',
                                                    'placeholder' => 'Enter Description',
                                                    'class' => 'form-control',
                                                    'value' => $getprodesc,
                                                    'rows' => 4,
                                                    'cols' => 4,
                                                    'autocomplete' => 'off',
                                                    'readonly' => true,
                                                );
                                                echo form_textarea($cAddr1data);
                                                ?>
                                                <span class="error"><?php echo form_error('pro[MAIN_SPARE_DESC]') ?></span>
                                            </div>
                                        </div>

                                       
                                    </div>




                          <?php  }?>
                                <?php echo form_close(); ?>







                                    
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



