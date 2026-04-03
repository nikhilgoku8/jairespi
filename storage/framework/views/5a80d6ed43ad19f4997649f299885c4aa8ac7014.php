<?php $__env->startSection('content'); ?>   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Patients</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/patients')); ?>">Patients</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="purple_hollow_btn">
                        <a href="<?php echo e(url('gdppa/patients/create')); ?>">Add New</a>
                    </div>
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

    <?php echo $__env->make('admin.patients.filter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('admin.patients.export', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
                        <div class="title">All Patients</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                        <?php if(in_array(Session::get('userType'), array('superadmin'))){ ?>
                        <div class="orange_filled_btn">
                            <a id="delete_records">Delete</a>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-1">#UID</th>
                                <th class="col-sm-2">USER DETAILS</th>
                                <th class="col-sm-1">LOCATION</th>
                                <th class="col-sm-2 center">RX</th>
                                <th class="col-sm-1 center">POP</th>
                                <th class="col-sm-1 center">ORDERS</th>
                                <th class="col-sm-1 center">STATUS</th>
                                <th class="col-sm-1">REG DATE</th>
                                <th class="col-sm-1 center">ACTION</th>
                            </tr>
                            <?php 
                            if(!empty($result)){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td><?php echo e($row->uid); ?></td>
                                <td>
                                    <strong style="text-decoration: underline;"><?php echo e($row->fname); ?> <?php echo e($row->mname); ?> <?php echo e($row->lname); ?></strong><br>
                                    <strong>Enrolment Date</strong> : <?php if(!empty($row->enrolment_date)): ?> <?php echo e(date('d-m-Y', strtotime($row->enrolment_date))); ?> <?php endif; ?> <br><br>
                                    <strong>Guardian Name</strong>: <?php echo e($row->guardian_name); ?><br>
                                    <strong>DOB</strong>: <?php echo e($row->dob); ?> | 
                                    <strong>Age</strong>: <?php echo e($row->age); ?><br>
                                    <strong>Gender</strong>: <?php echo e($row->gender); ?><br>
                                    <strong>Communication</strong>:<br>
                                    <?php echo e($row->comm_address); ?> <br> <?php echo e($row->city); ?> <br> <?php echo e($row->state); ?> <?php echo e($row->comm_pincode); ?><br>

                                    <strong>Mobile</strong> : <?php echo e($row->mobile_no); ?> <br>
                                    <strong>Alt Mobile</strong> :  <?php echo e($row->mobile_alt_no); ?> <br>
                                    <strong>Email</strong> : <?php echo e($row->email); ?>


                                </td>
                                <td><?php echo e($row->city); ?> <br> <?php echo e($row->state); ?></td>
                                <td>
                                    <div class="rx_details">                                        
                                        <?php
                                        if(!empty($patients_rx) && count($patients_rx) > 0){
                                            $i=1;
                                            foreach($patients_rx as $patient_rx){
                                                if($patient_rx->patient_id==$row->id){
                                                    if(!empty($patient_rx->rx_file1)){
                                                        if($i==1){ echo '<div class="sub_head">Showing Last 2</div>'; }
                                        ?>
                                                            <div class="box">
                                                                <span> <?php if(!empty($patient_rx->updated_at)): ?> <?php echo e(date('d-M-Y', strtotime($patient_rx->updated_at))); ?> <?php endif; ?></span> <br>
                                                                <span><a href="uploads/rx/<?php echo e($patient_rx->rx_file1); ?>" target="_blank">View</a></span><br>

                                                            </div>
                                        <?php
                                                    }
                                                    $i++;
                                                }
                                            }
                                            if($i==1){ echo '-'; }
                                        }else{ echo '-'; }
                                        ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="pop_details">
                                        <?php
                                        if(count($patients_pop) > 0){
                                            $i=1;
                                            foreach($patients_pop as $patient_pop){
                                                if($patient_pop->patient_id==$row->id){
                                                    if($i==1){ echo '<div class="sub_head">Last 2</div>'; }
                                        ?>
                                                    <div class="box">
                                                        <span><?php echo e(date('d-M-Y', strtotime($patient_pop->pop_date))); ?></span> <br>
                                                        <span><a href="uploads/pop/<?php echo e($patient_pop->pop_file1); ?>" target="_blank">View</a></span>
                                                    </div>
                                        <?php
                                                    $i++;
                                                }
                                            }
                                            if($i==1){ echo '-'; }
                                        }else{ echo '-'; }
                                        ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="order_details">
                                        <?php
                                        if(count($orders) > 0){
                                            $i=1;
                                            foreach($orders as $order){
                                                if($order->patient_id==$row->id){
                                                    if($i==1){ echo '<div class="sub_head">Last 2</div>'; }
                                        ?>
                                                    <div class="box">
                                                        <span><?php echo e(date('d-M-Y', strtotime($order->created_at))); ?></span> <br>
                                                        <span><a href="gdppa/orders/view/<?php echo e($order->id); ?>" target="_blank">View</a></span>
                                                    </div>
                                        <?php
                                                    $i++;
                                                }
                                            }
                                            if($i==1){ echo '-'; }
                                        }else{ echo 'No records'; }
                                        ?>
                                    </div>
                                </td>
                                <td class="center">
                                    <?php
                                    if(!empty($row->enrolment_date)){
                                        $to_date = time();
                                        $from_date = strtotime($row->enrolment_date);
                                        $day_diff = $to_date - $from_date;
                                        $completed_days = floor($day_diff/(60*60*24));
                                    }else{
                                        $completed_days = 0;
                                    }

                                    if($row->dropout_status=='yes'){
                                        echo '<span class="inactive">Dropout</span>';
                                    }else if($row->dropout_approval=='waiting'){
                                        echo '<span class="inactive">Dropout <br>Request</span>';
                                        if(in_array(Session::get('userType'), array('manager'))){
                                            echo '<br><br> <a href="'.url('gdppa/patients/editDropoutRequest/'.$row->id).'">Respond</a>';
                                        }
                                    }else if($row->reject_status=='yes'){
                                        echo '<span class="inactive">Rejected</span>';
                                        echo '<br><br><span>'.$row->reject_reason.'</span>';
                                    }else if($row->for_approval=='sent' && $row->approval_status=='yes' ){
                                        echo '<span class="active">Active</span>';
                                    }else if($row->for_approval=='sent' && $row->approval_status=='no' ){
                                        echo '<span class="pending">Waiting <br>for approval</span>';
                                    }else if($row->for_approval==null && $row->approval_status=='no' ){
                                        echo '<span class="pending">Registered</span>';
                                    }else if($row->for_approval==null && $row->approval_status=='yes' ){
                                        echo '<span class="pending">Edited</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if(!empty($row->created_at)): ?>
                                        Created by<br>
                                        <?php echo e($row->created_by); ?><br>
                                        <?php echo e(date('d-M-Y H:i:s', strtotime($row->created_at))); ?><br><br>
                                    <?php endif; ?>

                                    <?php if(!empty($row->updated_at)): ?>
                                        Updated by<br>
                                        <?php echo e($row->updated_by); ?><br>
                                        <?php echo e(date('d-M-Y H:i:s', strtotime($row->updated_at))); ?><br><br>
                                    <?php endif; ?>
                                </td>
                                <td class="center">
                                    <span class="checkbox">
                                        <input name="dataID" class="styled" type="checkbox" value="<?php echo e($row->id); ?>">
                                        <label for="checkbox1"></label>
                                    </span><br>

                                    <a href="<?php echo e(url('gdppa/patients/view/'.$row->id)); ?>" class="view_details">View</a>
                                    <?php if($row->dropout_status=='no'){ ?>
                                        <?php if(!in_array(Session::get('userType'), array('manager'))){ ?>
                                            <a href="<?php echo e(url('gdppa/patients/edit/'.$row->id)); ?>" class="edit_details">Edit</a><br>
                                            <a href="<?php echo e(url('gdppa/appointments/book/'.$row->id)); ?>" target="_blank" class="book_appointment">Book Appointment</a>
                                        <?php } ?>
                                        <a href="<?php echo e(url('gdppa/pop/patientDetails/'.$row->id)); ?>" target="_blank" class="pop_details">POP</a>
                                        <a href="<?php echo e(url('gdppa/patients/offers/'.$row->id)); ?>" target="_blank" class="followup_details">Offers</a>
                                        <!-- <a href="<?php echo e(url('gdppa/followups/view/'.$row->id)); ?>" target="_blank" class="followup_details">Followups</a> -->
                                    <?php } ?>
                                    
                                </td>
                            </tr>
                            <?php
                                $i++;
                               }
                            }else{
                            ?>
                                <tr>
                                    <td colspan="9" class="no_records"> No records </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="table_pagination">
                    <?php echo e($result->links()); ?>

                    <div class="clr"></div>
                </div>
            </div>

        </div>
        <!-- fourth_row end -->
    </div>
    <!-- /.row -->    

<script type="text/javascript">
$(document).ready(function() {

  $("#delete_records").on('click',(function(e){
    e.preventDefault();

    var dataID = [];
    $.each($("input[name='dataID']:checked"), function(){            
        dataID.push($(this).val());
    });

    if(dataID.length == 0){
        alert('No records are selected');
    }else{
        if (confirm('Are you sure you want to delete these records?')) {
            $.ajax({
                type: "POST",
                url: '<?php echo URL::to('/'); ?>/gdppa/patients/delete',
                data: {"_token":"<?php echo e(csrf_token()); ?>", "dataID":dataID},
                dataType: 'json',
                success: function(response) {
                    window.location.reload(true);
                }
            });
        }
    }
    
    

  }));

});
</script>

<?php $__env->stopSection(); ?>            
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\jairespi\resources\views/admin/patients/index.blade.php ENDPATH**/ ?>