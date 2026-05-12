
<div class="wrapper">

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->


        <!-- Main content -->
        <section class="content">
            <div class="" style="margin-top:10px;">
                <?php echo $this->session->flashdata('atarflash'); ?>
            </div>
            <div class="row">
                <div class="col-12">

                    <div class="card ">
                        <div class="card-header">
                            <h3 class="card-title">U-See U-Act List</h3>
                            
                            <a href="<?php echo BASE_URL('atar/usee/addUsee') ?>" class="btn btn-sm btn-primary float-right m-r-10" ><i class="fa fa-plus-circle" aria-hidden="true"></i> Add U-See U-Act</a>

                              <a href="http://104.211.139.218/dev_demo/current_demo/neoehs_demo_internal_demo/dashboard/" class="btn btn-sm btn-primary float-right m-r-10" >Back to Neoehs</a>
                            
                        </div>
                        
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th> ATAR ID </th>
                                        <th> U-See Type </th>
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




