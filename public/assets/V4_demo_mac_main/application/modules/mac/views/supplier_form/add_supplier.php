
<style>
    .modal-header{
        background: #e6af0a;
        padding : 10px;
    }
    .modal-title{
        color: white;
    }
    .form-group{
        margin-bottom: 0rem !important;
    }
</style>
<div class="modal-header">
    <h3 class="modal-title"> Add Supplier</h3>
    <button type="button" class="close" data-dismiss="modal">&times;</button>
</div>
<?php
 $editRespid = postData($getRespdatas,'id');

    echo form_open('mac/master/saveSupplier/'.$editRespid, 'class="form-horizontal" id="resp-type" novalidate')
    ?>



<!-- Modal body -->
<div class="modal-body">
    <?php $styleCSS = ($editRespid == '') ? '' : 'd-none' ?>
    
        <input type="hidden" name="insp[hiddenrespID]" value='<?php echo $editRespid; ?>'>


        
   <div class="row">
    <div class="col-md-4">
        <label for="loctyp"> Supplier ID <span class="error"> * </span></label>
        <?php
        $editRespname = postData($getRespdatas,'sup_id');
        $respName = [
            'name' => 'insp[sup_id]',
            'id' => 'sup_id',
            'class' => 'form-control',
            'value' => (!empty($editRespname)) ? $editRespname : $supid,
            'readonly'=>'',
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>

<div class="col-md-4">
        <label for="loctyp"> Supplier Name <span class="error"> * </span></label>
        <?php
        $editRespname = postData($getRespdatas,'sup_name');
        $respName = [
            'name' => 'insp[sup_name]',
            'id' => 'sup_name',
            'class' => 'form-control',
            'placeholder' => 'Enter Supplier Name',
            'value' => $editRespname,
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>

<div class="col-md-4">
        <label for="loctyp"> Phone Number <span class="error"> * </span></label>
        <?php
        $editRespname = postData($getRespdatas,'sup_phone');
        $respName = [
            'name' => 'insp[sup_phone]',
            'id' => 'sup_phone',
            'class' => 'form-control',
            'placeholder' => 'Enter Phone Number',
            'value' => $editRespname,
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>

</div>



<div class="row">
    

<div class="col-md-4">
        <label for="loctyp"> E-Mail <span class="error"> * </span></label>
        <?php
        $editRespname = postData($getRespdatas,'sup_email');
        $respName = [
            'name' => 'insp[sup_email]',
            'id' => 'sup_email',
            'class' => 'form-control',
            'placeholder' => 'Enter E-Mail',
            'value' => $editRespname,
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>

<div class="col-md-4">
        <label for="loctyp"> Address 1 <span class="error"> * </span></label>
        <?php
        $editRespname = postData($getRespdatas,'sup_address');
        $respName = [
            'name' => 'insp[sup_address]',
            'id' => 'sup_address',
            'class' => 'form-control',
            'placeholder' => 'Enter Address 1',
            'value' => $editRespname,
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>

<div class="col-md-4">
        <label for="loctyp"> Address 2 </label>
        <?php
        $editRespname = postData($getRespdatas,'sup_address_2');
        $respName = [
            'name' => 'insp[sup_address_2]',
            'id' => 'sup_address_2',
            'class' => 'form-control',
            'placeholder' => 'Enter Address 2',
            'value' => $editRespname,
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>


</div>


<div class="row">


<div class="col-md-4">
        <label for="loctyp"> City </label>
        <?php
        $editRespname = postData($getRespdatas,'sup_city');
        $respName = [
            'name' => 'insp[sup_city]',
            'id' => 'sup_city',
            'class' => 'form-control',
            'placeholder' => 'Enter City',
            'value' => $editRespname,
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>

<div class="col-md-4">
        <label for="loctyp"> State </label>
        <?php
        $editRespname = postData($getRespdatas,'sup_state');
        $respName = [
            'name' => 'insp[sup_state]',
            'id' => 'sup_state',
            'class' => 'form-control',
            'placeholder' => 'Enter State',
            'value' => $editRespname,
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>

<div class="col-md-4">
        <label for="loctyp"> Country </label>
        <?php
        $editRespname = postData($getRespdatas,'sup_country');
        $respName = [
            'name' => 'insp[sup_country]',
            'id' => 'sup_country',
            'class' => 'form-control',
            'placeholder' => 'Enter Country',
            'value' => $editRespname,
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>
    
</div>


<div class="row">
    



<div class="col-md-4">
        <label for="loctyp"> Zip Code </label>
        <?php
        $editRespname = postData($getRespdatas,'sup_zipcode');
        $respName = [
            'name' => 'insp[sup_zipcode]',
            'id' => 'sup_zipcode',
            'class' => 'form-control',
            'placeholder' => 'Enter Zip Code',
            'value' => $editRespname,
        ];
        echo form_input($respName);
        ?>
         <!--<span class="error"><?php echo form_error('insp[checklist_name]') ?></span>-->
        <label class="error loctyp_err">
            
        </label>
</div>
</div>





    
</div>

<!-- Modal footer -->
<div class="modal-footer justify-content-center">
    <button type="submit" class="btn btn-primary "><i class="fa fa-save"></i> Submit</button>
</div>
<?php form_close(); ?>

<script type="text/javascript">
    
    $(document).ready(function(){
        var GetErr = '';
         $.validator.addMethod('alphanumeric', function (value) {
            return /^[A-Za-z0-9/,.()%  ]*$/.test(value);
        }, "Please Enter valid Alphanumeric characters with allowed special charters are /,.()%");

        
    $.validator.addMethod('alphaspace',function (value) {
            return /^[A-Za-z ]*$/.test(value);
        },"Please Enter only Alphabetic characters");
        
       
      $("#resp-type").validate({
            success: function (error) {
                error.removeClass("error");
                 GetErr = 'no error';
                return GetErr;
            },

            rules: {
               
                "insp[sup_name]": {
                    required: true,
                },
                 "insp[sup_phone]": {
                    required: true,
                    number:true,
                    minlength: 6,
                maxlength: 15,
                },
                 "insp[sup_email]": {
                    email: true,
                    required: true,
                },
                "insp[sup_address]": {
                    required: true,
                },
                 "insp[sup_zipcode]": {
                    number:true,
                },
                
               
                
              },
            messages: {
                "insp[sup_name]": {
                    required: "Supplier Name is required"
                },
                 "insp[sup_phone]": {
                    required: "Phone Number is required"
                },
                 "insp[sup_email]": {
                    required: "E-Mail is required"
                },
                 "insp[sup_address]": {
                    required: "Address 1 is required"
                },
                
                
            },

        });

    $("#resp-type").submit(function(e){
        if(GetErr == ''){
             return false;
        }else{
       e.preventDefault();
       var formDatas = $('form').serialize();
        var url = "<?php echo BASE_URL('mac/master/saveSupplier') ?>";
        var data = formDatas;
        
        $.ajax({
            type : 'ajax',
            dataType : 'json',
            method : 'post',
            data : data,
            url : url,
            success : function(resp){
                var errMsgs = resp.status;
                console.log(resp)
                console.log(errMsgs)
                if(errMsgs == 'error'){
                   
                    $(".error").css('display','block');
                    $(".loctyp_err").text(resp.checklist_name)
                    
                    
                }else if(errMsgs){
                    window.location.reload();
                }else{
                    window.location.reload();
                }
                 
            }
        });
    }
      
    })
    
    
        
    });
   

</script>