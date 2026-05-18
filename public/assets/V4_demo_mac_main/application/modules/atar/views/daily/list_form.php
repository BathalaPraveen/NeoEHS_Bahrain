
<div class="wrapper">

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->


        <!-- Main content -->
        <section class="content">
            <div class="" style="margin-top:10px;">
                <?php echo $this->session->flashdata('dailyflash'); ?>
            </div>
            <div class="row">
                <div class="col-12">

                    <div class="card ">
                        <div class="card-header">
                            <h3 class="card-title">HSSE Daily Observation List</h3>
                             <?php
                            $groupid = getCurrentUserGroupId(); 
                                if($groupid != 4 ){
                        ?>
                            <a href="<?php echo BASE_URL('atar/daily/addDaily') ?>" class="btn btn-sm btn-primary float-right" ><i class="fa fa-plus-circle" aria-hidden="true"></i> Add Daily Observation</a>
                      <?php }?>
                        </div>
                        
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th> Daily Observation ID </th>
                                        <th> Location </th>
                                        <th> Date & Time </th>
                                        <th> Status </th>
                                        <th> Action</th>
                                    </tr>
                                </thead>

                            </table>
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





