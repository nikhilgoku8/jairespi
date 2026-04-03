<?php $__env->startSection('content'); ?>   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Doctorwise Enrolments</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/doctorwise_enrol')); ?>">Doctorwise Enrolments</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="dropdown_btn">
                        <select id="enolledPatientsYearDrpdwn">
                            <?php for($year=date('Y'); $year>=2022; $year--){ ?>
                            <option value="<?php echo $year; ?>" <?php if($request_year==$year){ echo 'selected'; } ?>><?php echo $year; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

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
                        <div class="title">Enrolments</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">

                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-2">Doctor</th>
                                <th>Jan</th>
                                <th>Feb</th>
                                <th>Mar</th>
                                <th>Apr</th>
                                <th>May</th>
                                <th>Jun</th>
                                <th>Jul</th>
                                <th>Aug</th>
                                <th>Sep</th>
                                <th>Oct</th>
                                <th>Nov</th>
                                <th>Dec</th>
                            </tr>
                            <?php 
                            // if(!empty($result)){
                            //    $i=1;
                            //    foreach ($result as $row){
                            ?>
                            <tr>
                                <td>Aniket Sharma</td>
                                <td>1</td>
                                <td>2</td>
                                <td>1</td>
                                <td>3</td>
                                <td>5</td>
                                <td>1</td>
                                <td>6</td>
                                <td>1</td>
                                <td>8</td>
                                <td>1</td>
                                <td>1</td>
                                <td>1</td>
                            </tr>
                            <tr>
                                <td>Rajesh Singh</td>
                                <td>1</td>
                                <td>2</td>
                                <td>1</td>
                                <td>3</td>
                                <td>5</td>
                                <td>1</td>
                                <td>6</td>
                                <td>1</td>
                                <td>8</td>
                                <td>1</td>
                                <td>1</td>
                                <td>1</td>
                            </tr>
                            <?php
                            //     $i++;
                            //    }
                            // }else{
                            ?>
                                <!-- <tr>
                                    <td colspan="13" class="no_records"> No records </td>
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
<?php echo $__env->make('admin.layout.master_clientdashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/clientdashboard/doctorwise_enrol.blade.php ENDPATH**/ ?>