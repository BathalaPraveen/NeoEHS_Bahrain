<?php
    
    
?>
<div class="wrapper">

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->


        <!-- Main content -->
        <section class="content">
            <div class="" style="margin-top:10px;">
                <?php echo $this->session->flashdata('hmpflash'); ?>
            </div>
            <div class="row">
                <div class="col-12">

                    <div class="card ">
                      


                         <div class="card-header">
                            <div class="col-9">
                            <h3 class="card-title">Schedule List</h3>
                        </div>
                           <div class="col-3 float-right">
                               <a href="<?php echo BASE_URL('mac/rec/recInfo') ?>" class="btn btn-sm btn-primary " > Back</a>

                               <a href="<?php echo BASE_URL('mac/rec/addSchl') ?>" class="btn btn-sm btn-primary" >Add Schedule</a>
                             </div>
                        </div>
                        
                        <!-- /.card-header -->
                        <div class="card-body">
                            <?php 
                            $formData = [
                                 'class'=>'form-horizontal',
                                 'id'=>'search_form',
                                 'novalidate'=>'novalidate'
                                 ];
                            
                            echo form_open('#', $formData);
                            ?>

                             <div class="row m-t-10">

                                           <div class="col-md-3">  

                                            <label>Machine Name</label>
                                            <?php
                                            $editMacNnalId = postData($getProgramdatas, 'MAC_ID', $this->input->post('pro[MAC_ID]'));

                                            $eMacNdata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAC_ID',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('MAC_ID', $dropMacname, $searchDashmac, $eMacNdata);
                                            ?>
                                            <span class="error"><?php echo form_error('MAC_ID') ?></span>

                                        </div>


                                        <div class="col-md-3">  

                                            <label>Engineer Name </label>
                                            <?php
                                            $editEngnalId = postData($getProgramdatas, 'MAIN_ASSIGNER_ID', $this->input->post('pro[MAIN_ASSIGNER_ID]'));

                                            $eEngdata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAIN_ASSIGNER_ID',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('MAIN_ASSIGNER_ID', $dropEmpname, $editEngnalId, $eEngdata);
                                            ?>
                                            <span class="error"><?php echo form_error('MAIN_ASSIGNER_ID') ?></span>

                                        </div>

                                        <div class="col-md-3">  

                                            <label>Maintenance type</label>
                                            <?php
                                            $editmainTyId = postData($getProgramdatas, 'MAIN_TYPE_ID', $this->input->post('pro[MAIN_TYPE_ID]'));

                                            $emainTydata = [
                                                'class' => 'form-control select2',
                                                'id' => 'MAIN_TYPE_ID',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('MAIN_TYPE_ID', $dropManname, $editmainTyId, $emainTydata);
                                            ?>
                                            <span class="error"><?php echo form_error('MAIN_TYPE_ID') ?></span>

                                        </div>


                                      

                                         <div class="col-md-3">  

                                            <label>Status</label>
                                            <?php

                                            $eLiStdata = [
                                                'class' => 'form-control select2',
                                                'id' => 'REC_MAIN_STATUS',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('REC_MAIN_STATUS', $ListOfFulstatus, $searchDash, $eLiStdata);
                                            ?>
                                            <span class="error"><?php echo form_error('REC_MAIN_STATUS') ?></span>

                                        </div>

                                          <div class="col-md-3">  

                                            <label>Maintenance Date</label>
                                            <?php
                                                $data = array(
                                                    'name' => 'MAIN_MAIN_DATE',
                                                    'id' => 'MAIN_MAIN_DATE',
                                                    'placeholder' => '',
                                                    'class' => 'form-control ',
                                                    'autocomplete' => 'off',
                                                    'value' => $startDate,
                                                );

                                                echo form_input($data);
                                                ?>  
                                            <span class="error"><?php echo form_error('MAIN_MAIN_DATE') ?></span>

                                        </div>


                                        

                                         <div class="col-md-3">  

                                            <label>From Date</label>
                                            <?php
                                                $data = array(
                                                    'name' => 'FROM_DATE',
                                                    'id' => 'FROM_DATE',
                                                    'placeholder' => '',
                                                    'class' => 'form-control ',
                                                    'autocomplete' => 'off',
                                                    'value' => $startDate,
                                                );

                                                echo form_input($data);
                                                ?> 
                                            <span class="error"><?php echo form_error('FROM_DATE') ?></span>

                                        </div>

                                         <div class="col-md-3">  

                                            <label>To Date</label>
                                           <?php
                                                $data = array(
                                                    'name' => 'TO_DATE',
                                                    'id' => 'TO_DATE',
                                                    'placeholder' => '',
                                                    'class' => 'form-control ',
                                                    'autocomplete' => 'off',
                                                    'value' => $startDate,
                                                );

                                                echo form_input($data);
                                                ?> 
                                            <span class="error"><?php echo form_error('TO_DATE') ?></span>

                                        </div>

                                         <div class="col-md-3">  

                                            <label>Year</label>
                                           <?php
                                                $yearData = [
                                                    'class' => 'form-control select2',
                                                    'id' => 'yearInfo'
                                                ];
                                                $yrInfo = ['' => 'Select Year', '2023' => '2023', '2022' => '2022', '2021' => '2021', '2020' => '2020', '2019' => '2019'];
                                                echo form_dropdown('yearInfo', $yrInfo, $yInfo, $yearData);
                                                ?>
                                            <span class="error"><?php echo form_error('yearInfo') ?></span>

                                        </div>
                                 
                                 <div class="col-md-2" style="margin-top:8px;">  
                                 <label ></label><br>
                                 <button  class="btn btn-success" id="searchbtn" name="search">Search</button>
                                 <input type="reset"  class="btn btn-danger" id="reset" name="reset"  value="Reset">
                               </div>
                                 
                             </div>
                          
                            <?php 
                            echo form_close(); ?>
                            <div class="card-body">
                            <table id="example12" class="table table-bordered table-striped" style="width:100%">
                                <thead>
                                    <tr>
                                        <th> Schedule Id </th>
                                        <th> Machine Name </th>
                                        <th> Engineer Name </th>
                                        <th> Maintenance Date </th>
                                        <th> Maintenance Type </th>
                                        <th> Status </th>
                                        <th> Created on</th>
                                        <th> Action</th>
                                    </tr>
                                </thead>

                            </table>
                        </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </section>
        <!-- /.content -->
    </div>

</div>

<script>

  $(document).ready(function () {

        var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
        var csrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';


        $(document).on("click", ".deleteSchl", function (e) {
            e.preventDefault();
            var url = '<?php echo BASE_URL("mac/rec/deleteSchl"); ?>';
            var deletId = $(this).attr("delt-id");

            deleteDatas(url, deletId, csrfName, csrfToken)


        });

        $("#FROM_DATE").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy'
        }).on('changeDate', function (selected) {
            var minDate = new Date(selected.date.valueOf());
            $('#TO_DATE').datepicker('setStartDate', minDate);

        });

        $("#MAIN_MAIN_DATE").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy'
        })

        $("#TO_DATE").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy'
        })


          function showtable(type){
       // alert(1);
      
    if(type =='reload'){

       $('#example12').DataTable().clear().destroy();
    }
    var tname = '<?php echo $this->security->get_csrf_token_name(); ?>';

    var table = $('#example12').DataTable({
        destroy: true,
         "bSort": true,
            responsive: true,
             "processing": true, 
            "serverSide": true, 
            "paging": true,
            "bSearchable": true,
            

   
           // dom: "<'row'<'col-sm-12'tr>>" +"<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
             dom: "<'row'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-6'f><'col-sm-12 col-md-2'B>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            "ajax": {
                "url": "<?php echo isset($ajaxurl) ? site_url($ajaxurl) : '' ?>",
                "type": "POST",
                "data": function (d) {

            d.searchextra = $('#search_form').serializeArray();
                    d.<?php echo $this->security->get_csrf_token_name(); ?> ='<?php echo $this->security->get_csrf_hash(); ?>';
        }
        },
             buttons: [{
                    extend: 'print',
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }}, {
                    extend: 'pdf',
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }}, {
                    extend: 'excel',
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }}]
              
           
        });
        table.buttons().container()
                .appendTo($('div.eight.column:eq(0)', table.table().container()));
        $('.dt-buttons').find('.buttons-pdf').empty().removeClass('dt-button');
        $('.dt-buttons').find('.buttons-print').empty().removeClass('dt-button');
        $('.dt-buttons').find('.buttons-excel').empty().removeClass('dt-button');
        $('.dt-buttons').find('.buttons-copy').empty().removeClass('dt-button');
        $('.dt-buttons').find('.buttons-csv').empty().removeClass('dt-button');

        var pdfPath = '<i class="fa fa-file-pdf" aria-hidden="true" style="font-size: 24px;color: #ffffff;"></i>';
        var printPath = '<i class="fa fa-print" aria-hidden="true"  style="font-size: 24px;color: #ffffff;"></i>';
        var excelPath = '<i class="fa fa-file-excel" aria-hidden="true" style="font-size: 24px;color: #ffffff;"></i>';

       
        $('.dt-buttons').find('.buttons-pdf').append(pdfPath).attr("data-toggle", 'tooltip').attr('title', 'Export to PDF').attr('data-placement', 'bottom');
        $('.dt-buttons').find('.buttons-print').append(printPath).attr("data-toggle", 'tooltip').attr('title', 'Print').attr('data-placement', 'bottom');
        $('.dt-buttons').find('.buttons-excel').append(excelPath).attr("data-toggle", 'tooltip').attr('title', 'Export to Excel').attr('data-placement', 'bottom');
       
    return table;   
}


  showtable('init');

       
         $(document).on("click", "#searchbtn", function (e) {
            e.preventDefault();
            var table = showtable('reload');
            table.draw();
        });
        $('#reset').click(function (e) {
             e.preventDefault();
            $('#MAC_ID').val('').trigger('change');
            $('#MAIN_ASSIGNER_ID').val('').trigger('change');
            $('#MAIN_TYPE_ID').val('').trigger('change');
            $('#REC_MAIN_STATUS').val('').trigger('change');
            $('#yearInfo').val('').trigger('change');

            $('#MAIN_MAIN_DATE').val('');
            $('#FROM_DATE').val('');
            $('#TO_DATE').val('');

            $('form#search_form').trigger("reset");

            var tableids = showtable('reload');
            tableids.ajax.reload( null, false );


    });

       
    });
</script>

<style>
 .datepicker.datepicker-dropdown.dropdown-menu.datepicker-orient-left.datepicker-orient-top {
    z-index: 2000 !important;
}

 #example12>thead>tr{
            background: -webkit-linear-gradient(90deg, #2768ad 30%, #3bb4ed 70%);
                color: #fff;
    }
    
    </style>

