<?php $userType = Session::get('userType'); ?>



<?php $__env->startSection('content'); ?>   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Orders</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/orders')); ?>">orders</a></li>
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

    <?php echo $__env->make('admin.orders.filter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('admin.orders.export', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
                        <div class="title">All orders</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                        
                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th>DATE</th>
                                <th class="col-sm-2">ORDER DETAILS</th>
                                <th class="col-sm-2">USER DETAILS</th>
                                <th>Rx</th>
                                <th>POP</th>
                                <th class="col-sm-3">SCHEME</th>
                                <th class="center">STATUS</th>
                                <th class="center">ACTION</th>
                            </tr>
                            <?php 
                            if(!empty($result) && count($result) > 0){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td><?php echo e(date('d-M-Y', strtotime($row->created_at))); ?></td>
                                <td>
                                    <strong>ID</strong><br>
                                    #<?php echo e($row->order_ref_id); ?><br>
                                </td>
                                <td>
                                    <a href="<?php echo e(url('gdppa/patients/view/'.$row->patient_id)); ?>" target="_blank"><?php echo e($row->patient_fname); ?> - <?php echo e($row->patient_uid); ?></a><br>
                                    <strong>Mobile</strong><br>
                                    <?php echo e($row->patient_mobile_no); ?> / <?php echo e($row->patient_alt_mobile_no); ?><br>
                                    <strong>Address</strong><br>
                                    <?php echo e($row->patient_delivery_address); ?><br>
                                    <strong>City</strong>: <?php echo e($row->city); ?><br>
                                    <strong>State</strong>: <?php echo e($row->state); ?><br>
                                    <strong>Pincode</strong>: <?php echo e($row->patient_delivery_pincode); ?><br>
                                </td>
                                <!-- <td><a href="uploads/rx/<?php echo e($row->rx_file1); ?>" target="_blank">View</a></td> -->
                                <td>
                                    <div class="rx_details">                                        
                                        <?php
                                        if(!empty($patients_rx) && count($patients_rx) > 0){
                                            $i=1;
                                            foreach($patients_rx as $patient_rx){
                                                if($patient_rx->patient_id==$row->patient_id){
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
                                <!-- <td><a href="<?php echo e(url('gdppa/pop/view/'.$row->patient_pop_id)); ?>" target="_blank">View</a></td> -->
                                <td>
                                    <div class="pop_details">
                                        <?php
                                        // if(count($patients_pop) > 0){
                                        if(!empty($patients_pop) && count($patients_pop) > 0){
                                            $i=1;
                                            foreach($patients_pop as $patient_pop){
                                                if($patient_pop->patient_id==$row->patient_id){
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
                                <td><?php echo e($row->scheme_offer); ?></td>
                                <td class="center">
                                    <?php if($row->order_status=='waiting'): ?>
                                        <span class="order_pending"><?php echo e($row->order_status); ?></span>
                                    <?php elseif($row->order_status=='processing'): ?>
                                        <span class="order_pending"><?php echo e($row->order_status); ?></span>
                                    <?php elseif($row->order_status=='dispatched'): ?>
                                        <span class="order_dispatched"><?php echo e($row->order_status); ?></span>
                                    <?php elseif($row->order_status=='delivered'): ?>
                                        <span class="order_delivered"><?php echo e($row->order_status); ?></span>
                                    <?php elseif($row->order_status=='cancelled'): ?>
                                        <span class="order_cancelled"><?php echo e($row->order_status); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="center">
                                    <!-- <span class="checkbox">
                                        <input name="dataID" class="styled" type="checkbox" value="<?php echo e($row->id); ?>">
                                        <label for="checkbox1"></label>
                                    </span><br> -->
                                    <a href="<?php echo e(url('gdppa/orders/view/'.$row->id)); ?>" class="view_details">View Details</a><br>

                                    <?php if(in_array($userType, array('superadmin','manager','executive'))): ?>
                                        <a href="<?php echo e(url('gdppa/orders/editDelivery/'.$row->id)); ?>" class="edit_details">Edit Details</a>
                                    <?php elseif(in_array($userType, array('superadmin','manager','warehouse_manager'))): ?>
                                        <a href="<?php echo e(url('gdppa/orders/edit/'.$row->id)); ?>" class="edit_details">Edit Details</a>
                                    <?php endif; ?>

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
                url: '<?php echo URL::to('/'); ?>/gdppa/orders/delete',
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
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/orders/all.blade.php ENDPATH**/ ?>