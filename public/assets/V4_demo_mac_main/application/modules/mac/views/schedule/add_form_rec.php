<?php
$cntrID = postData($getProgramdatas, 'MAIN_AUTO_ID', 0);
$formTitle = ($editId > 0 ) ? 'Edit Schedule List' : 'Add Schedule List';

$startsDate = postData($getProgramdatas, 'MAIN_MAIN_DATE');
$endsDate = postData($getProgramdatas, 'REC_EXP_DATE');



    $startDate = ($startsDate != '') ? date('d-m-Y', strtotime($startsDate)) : '';
    $endDate = ($endsDate != '') ? date('d-m-Y', strtotime($endsDate)) : '';


?>
<style>
    #map {

        height:360px;
        width: 100%;
    }
    .keyContdetails{
        border: 2px solid #1e6dab;
    }
    .imgupload{
        width: 100%;
        height: 100%;
    }
    .fileinput img{
        width: 100%;
        height: 100%;
    }

</style>
<style>
    .deptBordstyl{
        border: 3px solid #296dc6;
    padding: 10px;
    }
    .addMorcerti{
        margin-top: -31px;
        margin-right: 10px;
    }
    .othercertiDet{
        border: 3px solid #f3b908;
        padding: 10px;
        margin-top: 10px;
        margin-bottom: 10px;
    }
    .imgupload{
        width: 100%;
        height: 100%;
    }
    .fileinput img{
        width: 100%;
        height: 100%;
    }
     .emplBorder{
        background-color: #007bff;
    }
    .panel-body{
            border: 2px solid #227bff;
    }
</style>

<div class="wrapper">


    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">


        <!-- Main content -->
        <section class=" content">
            <div class="container-fluid">

                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">


                        <!-- general form elements -->
                        <div class="card card-headprimary">
                            <div class="row headingStyl">
                               <div class="col-md-12">
                                    <h4><?php echo $formTitle; ?></h4>
                                    <a href="<?php echo BASE_URL('mac/rec/SchlInfo') ?>"><button type="button" class="btn btn-primary backBtns">Back</button></a>
                                </div>
                            </div>


                             <?php 
                             if(!empty($cntrID)){
                                 echo form_open_multipart('mac/rec/saveSchl/'. encryptval($cntrID) , 'class="form-horizontal" id="company-profile" novalidate'); 
                             }else{
                                 echo form_open_multipart('mac/rec/saveSchl/' , 'class="form-horizontal" id="company-profile" novalidate'); 
                             }
                               
                                
                                ?>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="box-header with-border emplBorder" >
                                            <h5 class=""> Schedule List Detail </h5>
                                        </div>

                                    </div>
                                </div>
                               <div class="panel-body col-md-12">

                                    <div class="row m-t-10 m-l-10">
                                        <div class="col-md-4">

                                            <label>Schedule ID </label>
                                            <?php
                                            $AutoId = isset($getProgramdatas->MAIN_ID) && !empty($getProgramdatas->MAIN_ID) ? $getProgramdatas->MAIN_ID : $getAutoId;
                                            $cMaildatas = [
                                                'name' => 'pro[MAIN_ID]',
                                                'class' => 'form-control',
                                                'value' => $AutoId,
                                                'autocomplete' => 'off',
                                                'readonly' => TRUE
                                            ];
                                            echo form_input($cMaildatas);
                                            ?>
                                            <label class="error"><?php echo form_error('pro[MAIN_ID]') ?></label>

                                        </div>

                                        <div class="col-md-4">

                                            <label>Machine  Name  <span class="error"> * </span></label>
                                            <?php
                                            $editTerminalId = postData($getProgramdatas, 'MAC_ID', $this->input->post('pro[MAC_ID]'));

                                            $eLoctdata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAC_ID',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('pro[MAC_ID]', $dropMacname, $editTerminalId, $eLoctdata);
                                            ?>
                                            <span class="error"><?php echo form_error('pro[MAC_ID]') ?></span>

                                        </div>

                                        <div class="col-md-4">

                                            <label>Maintenance Type </label>
                                            <?php
                                            $editMainTypinalId = postData($getProgramdatas, 'MAIN_TYPE_ID', $this->input->post('pro[MAIN_TYPE_ID]'));

                                            $eManTydata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAIN_TYPE_ID',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('pro[MAIN_TYPE_ID]', $dropManname, $editMainTypinalId, $eManTydata);
                                            ?>
                                            <span class="error"><?php echo form_error('pro[MAIN_TYPE_ID]') ?></span>

                                        </div>
                                
                                        <div class="col-md-4">

                                            <label >Maintenance Date </label><br>
                                            <div>

                                                <?php
                                                $data = array(
                                                    'name' => 'pro[MAIN_MAIN_DATE]',
                                                    'id' => 'MAIN_MAIN_DATE',
                                                    'placeholder' => '',
                                                    'class' => 'form-control ',
                                                    'autocomplete' => 'off',
                                                    'value' => $startDate,
                                                );

                                                echo form_input($data);
                                                ?>  
                                                <label class="error"><?php echo form_error('pro[MAIN_MAIN_DATE]') ?></label>

                                            </div>
                                        </div>



                                        <div class="col-md-4">

                                            <label>Engineer Name<span class="error"> * </span></label>
                                            <?php
                                            $editEmpnalId = postData($getProgramdatas, 'MAIN_ASSIGNER_ID', $this->input->post('pro[MAIN_ASSIGNER_ID]'));

                                            $eEngindata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAIN_ASSIGNER_ID',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('pro[MAIN_ASSIGNER_ID]', $dropEmpname, $editEmpnalId, $eEngindata);
                                            ?>
                                            <span class="error"><?php echo form_error('pro[MAIN_ASSIGNER_ID]') ?></span>

                                        </div>

                                        <div class="col-md-4">

                                            <label>Alert Before</label>
                                            <?php
                                            $editAlbrnalId = postData($getProgramdatas, 'MAIN_ALERT_BFR', $this->input->post('pro[MAIN_ALERT_BFR]'));
                                            $eAlbrdata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAIN_ALERT_BFR',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('pro[MAIN_ALERT_BFR]', $alertTypInt, $editAlbrnalId, $eAlbrdata);
                                            ?>
                                            <span class="error"><?php echo form_error('pro[MAIN_ALERT_BFR]') ?></span>

                                        </div>

                                        <div class="col-md-4">

                                            <label> Alert Before Type</label>
                                            <?php
                                            $editAlTypnalId = postData($getProgramdatas, 'MAIN_ALERT_BFR_TYPE', $this->input->post('pro[MAIN_ALERT_BFR_TYPE]'));
                                            $eAlTypdata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAIN_ALERT_BFR_TYPE',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('pro[MAIN_ALERT_BFR_TYPE]', $idTypeData, $editAlTypnalId, $eAlTypdata);
                                            ?>
                                            <span class="error"><?php echo form_error('pro[MAIN_ALERT_BFR_TYPE]') ?></span>

                                        </div>

                                        <div class="col-md-4">

                                            <label>Alert Interval</label>
                                            <?php
                                             $editAlInnalId = postData($getProgramdatas, 'MAIN_ALERT_INTERVEL', $this->input->post('pro[MAIN_ALERT_INTERVEL]'));
                                            $eAlIndata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAIN_ALERT_INTERVEL',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('pro[MAIN_ALERT_INTERVEL]', $alertTypInt, $editAlInnalId, $eAlIndata);
                                            ?>
                                            <span class="error"><?php echo form_error('pro[MAIN_ALERT_INTERVEL]') ?></span>

                                        </div>

                                        <div class="col-md-4">

                                            <label>Alert Interval Type</label>
                                            <?php
                                            $editAlTyInpnalId = postData($getProgramdatas, 'MAIN_ALERT_INTERVEL_TYPE', $this->input->post('pro[MAIN_ALERT_INTERVEL_TYPE]'));
                                            $eAlTyIndata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAIN_ALERT_INTERVEL_TYPE',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('pro[MAIN_ALERT_INTERVEL_TYPE]', $idTypeData, $editAlTyInpnalId, $eAlTyIndata);
                                            ?>
                                            <span class="error"><?php echo form_error('pro[MAIN_ALERT_INTERVEL_TYPE]') ?></span>

                                        </div>
                                        </div>

                                        <div class="row m-t-10 m-l-10">

                                         <div class="col-md-4">

                                            <label> Alert Format</label>
                                            <?php
                                             $editAlfrInpnalId = postData($getProgramdatas, 'MAIN_ALERT_FORMAT', $this->input->post('pro[MAIN_ALERT_FORMAT]'));
                                            $eAlfrdata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAIN_ALERT_FORMAT',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('pro[MAIN_ALERT_FORMAT]', $AlertFormt, $editAlfrInpnalId, $eAlfrdata);
                                            ?>
                                            <span class="error"><?php echo form_error('pro[MAIN_ALERT_FORMAT]') ?></span>

                                        </div>
                                    </div>



                                        
                                       
                                    
                                    <div class="row m-t-10 m-l-10">


                                        <div class="col-sm-8">
                                            <!-- textarea -->
                                            <div class="form-group">
                                                <label> Description </label>
                                                <?php
                                                $getprodesc = isset($getProgramdatas->MAIN_DESC) && !empty($getProgramdatas->MAIN_DESC) ? $getProgramdatas->MAIN_DESC : set_value('pro[MAIN_DESC]');
                                                $cAddr1data = array(
                                                    'name' => 'pro[MAIN_DESC]',
                                                    'id' => 'MAIN_DESC',
                                                    'placeholder' => 'Enter Description',
                                                    'class' => 'form-control',
                                                    'value' => $getprodesc,
                                                    'rows' => 4,
                                                    'cols' => 4,
                                                    'autocomplete' => 'off'
                                                );
                                                echo form_textarea($cAddr1data);
                                                ?>
                                                <span class="error"><?php echo form_error('pro[MAIN_DESC]') ?></span>
                                            </div>
                                        </div>

                                       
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
                                <?php echo form_close(); ?>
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
                                $("#MAIN_MAIN_DATE").datepicker({
            autoclose: true,
            //   startDate: new Date(),
            format: 'dd-mm-yyyy'
        }).on('changeDate', function (selected) {
            var minDate = new Date(selected.date.valueOf());
            $('#REC_EXP_DATE').datepicker('setStartDate', minDate);
        });


        $("#REC_EXP_DATE").datepicker({
            autoclose: true,
            //   startDate: new Date(),
            format: 'dd-mm-yyyy'
        }).on('changeDate', function (selected) {
            var minDate = new Date(selected.date.valueOf());
        });
     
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

                "pro[MAC_ID]": {
                    required: true
                },
                "pro[MAIN_ASSIGNER_ID]": {
                    required: true,
                },
                
            },
            messages: {
                "pro[MAC_ID]": {
                    required: "Machine Name is required"
                },
                "pro[MAIN_ASSIGNER_ID]": {
                    required: "Engineer Name is required"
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
