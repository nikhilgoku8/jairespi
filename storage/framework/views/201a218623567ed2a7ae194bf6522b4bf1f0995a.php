<?php $__env->startSection('content'); ?>   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Top Performing States</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/ecodewise_top_state')); ?>">Top Performing States</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="orange_hollow_btn">
                        <a id="filter_option">Filter</a>
                    </div>
                    <div class="blue_filled_btn">
                        <a id="export_option">Export</a>
                    </div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <?php echo $__env->make('admin.clientdashboard.filter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('admin.clientdashboard.export', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="row">
        <div class="fourth_row">
            
            <div class="my_panel">
                
                <?php if(Session::has('success')): ?>
                    <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
                <?php endif; ?>
                <?php if(Session::has('error')): ?>
                    <div class="alert alert-danger"><?php echo e(Session::get('error')); ?></div>
                <?php endif; ?>


                <div class="upper_sec">
                    <div class="left_section">
                        <div class="title">States</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-2">State</th>
                                <th class="col-sm-2">ME Registrations</th>
                                <th class="col-sm-2">JE Registrations</th>
                                <th class="col-sm-2">Total Digital Registrations</th>
                            </tr>
                            <?php 
                            // if(!empty($result)){
                            //    $i=1;
                            //    foreach ($result as $row){
                            ?>
                            <tr>
                                <td>Maharashtra</td>
                                <td>103</td>
                                <td>202</td>
                                <td>305</td>
                            </tr>
                            <tr>
                                <td>Karnataka</td>
                                <td>103</td>
                                <td>202</td>
                                <td>305</td>
                            </tr>
                            <?php
                            //     $i++;
                            //    }
                            // }else{
                            ?>
                                <!-- <tr>
                                    <td colspan="9" class="no_records"> No records </td>
                                </tr> -->
                            <?php
                            // }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- fourth_row end -->
    </div>
    <!-- /.row -->    

<?php $__env->stopSection(); ?>            
<?php echo $__env->make('admin.layout.master_clientdashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/clientdashboard/ecodewise_top_state.blade.php ENDPATH**/ ?>