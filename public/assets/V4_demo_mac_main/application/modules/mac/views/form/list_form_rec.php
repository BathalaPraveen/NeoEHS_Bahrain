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
                            <h3 class="card-title">Machine List</h3>
                        </div>
                           <div class="col-4 float-right">
                               <a href="<?php echo BASE_URL('mac/dashboard/main_dashboard') ?>" class="btn btn-sm btn-primary " > Back</a>

                               <a href="<?php echo BASE_URL('mac/rec/SchlInfo') ?>" class="btn btn-sm btn-primary " ><i class="fas fa-wrench"></i> View Maintanence</a>

                            <a href="<?php echo BASE_URL('mac/rec/addRec') ?>" class="btn btn-sm btn-primary" >Add Machine</a>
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

                                            <label>Specific Location</label>
                                            <?php
                                            $editMacNnalId = postData($getProgramdatas, 'SPECIFIC_LOC_NAME', $this->input->post('pro[SPECIFIC_LOC_NAME]'));

                                            $eSpecNdata = [
                                                'class' => 'form-control select2',
                                                'id' => 'SPECIFIC_LOC_NAME',
                                                'checkSelect' => 'select2'
                                            ];
                                            echo form_dropdown('SPECIFIC_LOC_NAME', $dropSpec, $searchDashLoc, $eSpecNdata);
                                            ?>
                                            <span class="error"><?php echo form_error('SPECIFIC_LOC_NAME') ?></span>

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
                                        <th> Machine ID </th>
                                        <th> Machine Name </th>
                                        <th> Supplier Name </th>
                                        <th> Terminal </th>
                                        <th> Specific Location </th>
                                        <th> Created On </th>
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


        $(document).on("click", ".deleteHmp", function (e) {
            e.preventDefault();
            var url = '<?php echo BASE_URL("mac/rec/deleteRec"); ?>';
            var deletId = $(this).attr("delt-id");

            deleteDatas(url, deletId, csrfName, csrfToken)


        });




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
            $('#SPECIFIC_LOC_NAME').val('').trigger('change');

            $('form#search_form').trigger("reset");

            var tableids = showtable('reload');
            tableids.ajax.reload( null, false );


    });
       

    });
</script>

<style>


 #example12>thead>tr{
            background: -webkit-linear-gradient(90deg, #2768ad 30%, #3bb4ed 70%);
                color: #fff;
    }
    
    </style>

