<?php $userType = Session::get('userType'); ?>



<?php $__env->startSection('content'); ?>   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Completed Tasks</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/tasks/pending')); ?>">Tasks</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <!-- <div class="orange_hollow_btn">
                        <a id="filter_option">Filter</a>
                    </div> -->
                    <div class="blue_filled_btn">
                        <a id="export_option">Export</a>
                    </div>
                    
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <?php echo $__env->make('admin.tasks.filter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('admin.tasks.export', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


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
                        <div class="title">All Tasks</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                        
                    </div>
                </div>
                <div class="details_table">
                    <table class="data_table">
                        <tbody>
                            <tr>
                                <th class="col-sm-1">TASK DATE</th>
                                <th class="col-sm-1">ENROL DATE</th>
                                <th class="col-sm-1">PATIENT UID</th>
                                <th class="col-sm-2">PATIENT</th>
                                <th class="col-sm-2">REMARK</th>
                                <th class="col-sm-1 center">STATUS</th>
                                <th class="col-sm-1">Created By</th>
                                <th class="col-sm-1">Updated By</th>
                                <th class="col-sm-1 center">ACTION</th>
                            </tr>
                            <?php 
                            if(!empty($result) && count($result) > 0){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td><?php echo e(date('d-M-Y', strtotime($row->task_date))); ?></td>
                                <td><?php echo e(date('d-M-Y', strtotime($row->enrolment_date))); ?></td>
                                <td><?php echo e($row->patient_uid); ?></td>
                                <td>
                                    <a href="<?php echo e(url('gdppa/patients/view/'.$row->patient_id)); ?>" target="_blank"><?php echo e($row->fname); ?> <?php echo e($row->mname); ?> <?php echo e($row->lname); ?></a><br>
                                    <?php //echo '<span class="pending">'.$row->call_type.'</span>'; ?>
                                </td>
                                <td><?php echo e($row->remark); ?></td>
                                <td>
                                    <?php if($row->status=='completed'): ?>
                                        <span class="active">Completed</span>
                                    <?php else: ?>
                                        <?php if(strtotime($row->task_date) > strtotime(date('d-M-Y'))): ?>
                                            <span class="pending">Upcoming</span>
                                        <?php else: ?>
                                            <span class="inactive">Pending</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($row->created_by); ?> <br> <?php echo e($row->created_at); ?></td>
                                <td><?php echo e($row->updated_by); ?> <br> <?php echo e($row->updated_at); ?></td>
                                <td class="center">
                                    <!-- @if($row->status!='completed') -->
                                        <a class="followup_details __inititeCallBtn" data-uid="<?php echo e($row->patient_uid); ?>">Call</a>
                                        <a href="<?php echo e(url('gdppa/tasks/edit/'.$row->id)); ?>" class="edit_details">Edit Details</a>
                                    <!-- @else
                                        -
                                    @endif -->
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
                <?php if(method_exists($result, 'links')): ?>
                <div class="table_pagination">
                    <?php echo e($result->links()); ?>

                    <div class="clr"></div>
                </div>
                <?php endif; ?>
            </div>

        </div>
        <!-- fourth_row end -->
    </div>
    <!-- /.row -->    

<script type="text/javascript">
$(document).ready(function() {

    $(document).on("click", '.inititeCallBtn', (function(event) { 
        $(this).html("Calling...");
        var patient_uid = $(this).data('uid');        
        $.ajax({
            type: "POST",
            url: '<?php echo URL::to('/'); ?>/gdppa/tasks/initiateCall',
            data: {"_token":"<?php echo e(csrf_token()); ?>", "patient_uid":patient_uid},
            dataType: 'json',
            success: function(response) {
                
            }
        });
    }));

});
</script>

<script src="<?php echo e(asset('admin/assets/js/export-csv-plugin.js')); ?>"></script>
<script>
    $('#export_csv').click(function(){
        $.exportCSV(
            [
        this, //Do not change
        '.data_table', //Selected table, Required, Type: string
        9, //All columns number,  Required, Type: number
        ['TASK DATE', 'ENROL DATE', 'PATIENT UID', 'PATIENT', 'REMARK', 'STATUS', 'Created By', 'Updated By ', 'ACTION'],  //Column names, Required, Type: array
        'completed-tasks-csv', //The download prefix name, Required, Default: 'download', Type: string
        '-', // A date separator in a file, Default: '-', Type: string
        '_', // A time separator in a file, Default: '_', Type: string
        10 // The length of random digits, Default: 6, Type: number
        ]
    );
    })
</script>

<?php $__env->stopSection(); ?>            
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\jairespi\resources\views/admin/tasks/completed.blade.php ENDPATH**/ ?>