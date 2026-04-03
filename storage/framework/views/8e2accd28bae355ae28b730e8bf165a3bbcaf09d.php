<?php $__env->startSection('content'); ?>   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">POP</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/pop')); ?>">POP</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <?php if(!empty($patientID)){ ?>
                        <?php if(!empty($result[0]->dropout_status) && $result[0]->dropout_status!='yes'){ ?>
                        <div class="purple_hollow_btn">
                            <a href="<?php echo e(url('gdppa/pop/create/')); ?>/<?php echo e($patientID); ?>">Add New</a>
                        </div>
                        <?php } ?>
                    <?php } ?>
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

    <?php echo $__env->make('admin.pop.filter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('admin.pop.export', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
                        <div class="title">POP Data</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                        
                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th>Date</th>
                                <th>Patient</th>
                                <th>POP</th>
                                <!-- <th>POP Qty</th>
                                <th>Order Qty</th> -->
                                <th>Offer</th>
                                <th class="center">Approval</th>
                                <th>Updated By</th>
                                <th class="action">ACTION</th>
                            </tr>
                            <?php
                            if(!empty($result) &&  count($result) > 0){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td><?php echo e(date('d-M-Y', strtotime($row->pop_date))); ?></td>
                                <td><a href="<?php echo e(url('gdppa/patients/view/')); ?>/<?php echo e($row->patient_id); ?>" target="_blank"><?php echo e($row->fname); ?> <?php echo e($row->mname); ?> <?php echo e($row->lname); ?> - <?php echo e($row->patient_uid); ?></a></td>
                                <td><a href="uploads/pop/<?php echo e($row->pop_file1); ?>" target="_blank"><?php echo e($row->pop_file1); ?></a></td>
                                <!-- <td><?php echo e($row->pop_qty); ?></td>
                                <td><?php echo e($row->order_qty); ?></td> -->
                                <td><?php echo e($row->offer); ?></td>
                                <td  class="center">
                                    <?php 
                                    if($row->approval_status=='no'){
                                        echo '<span class="inactive">Pending</span>';
                                    }else if($row->approval_status=='yes'){
                                        echo '<span class="active">Approved</span><br>';
                                        echo date('d-M-Y H:i', strtotime($row->approval_status_date));
                                    }
                                    ?>
                                </td>
                                <td><?php echo e($row->updated_by); ?> <br> <?php echo e(date('d-M-Y H:i', strtotime($row->updated_at))); ?></td>
                                <td class="action">
                                    <span class="checkbox">
                                        <input name="dataID" class="styled" type="checkbox" value="<?php echo e($row->id); ?>">
                                        <label for="checkbox1"></label>
                                    </span><br>

                                    <a href="<?php echo e(url('gdppa/pop/view/'.$row->id)); ?>" class="view_details">View Details</a><br>
                                    <a href="<?php echo e(url('gdppa/pop/edit/'.$row->id)); ?>" class="edit_details">Edit Details</a>
                                    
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
                url: '<?php echo URL::to('/'); ?>/gdppa/pop/delete',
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
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/pop/index.blade.php ENDPATH**/ ?>