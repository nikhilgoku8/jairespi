

<?php $__env->startSection('content'); ?>   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Followups</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/followups')); ?>">Followups</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <?php if(!empty($patientID)){ ?>
                    <div class="purple_hollow_btn">
                        <a href="<?php echo e(url('gdppa/followups/create/')); ?>/<?php echo e($patientID); ?>">Add New</a>
                    </div>
                    <?php } ?>
                    <!-- <div class="orange_hollow_btn">
                        <a onclick="patientsFilters()">Filter</a>
                    </div> -->
                    <!-- <div class="blue_filled_btn">
                        <a href="#">My Activities</a>
                    </div> -->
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
                        <div class="title">Followups Data - <?php echo e(count($result)); ?> Days</div>
                        <?php if(!empty($result[0]->fname)): ?>
                        <div class="sub_title"><?php echo e($result[0]->fname); ?> <?php echo e($result[0]->lname); ?> - <?php echo e($result[0]->patient_uid); ?></div>
                        <?php endif; ?>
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
                                <th>Feedback</th>
                                <th>Created By</th>
                                <th>Updated By</th>
                            </tr>
                            <?php
                            if(!empty($result)){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td><?php echo e(date('d-M-Y', strtotime($row->followup_date))); ?></td>
                                <td><a href="<?php echo e(url('gdppa/patients/view/')); ?>/<?php echo e($row->patient_id); ?>" target="_blank"><?php echo e($row->fname); ?> <?php echo e($row->mname); ?> <?php echo e($row->lname); ?></a></td>
                                <td><?php echo e($row->feedback); ?></td>
                                <td><?php echo e($row->created_by); ?> <br> <?php echo e($row->created_at); ?></td>
                                <td><?php echo e($row->updated_by); ?> <br> <?php echo e($row->updated_at); ?></td>
                            </tr>
                            <?php
                                $i++;
                               }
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
                url: '<?php echo URL::to('/'); ?>/gdppa/followups/delete',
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
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/followups/index.blade.php ENDPATH**/ ?>