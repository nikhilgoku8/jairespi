<?php $userType = Session::get('userType'); ?>



<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Registered Patients Tasks</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/tasks/registered-patients-pending')); ?>">Registered Patients Pending Tasks</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn"><a href="gdppa/tasks">Back</a></div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <div class="row">

        <div class="my_panel form_box">

            <?php if(Session::has('success')): ?>
                <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
            <?php endif; ?>
            <?php if(Session::has('error')): ?>
                <div class="alert alert-danger"><?php echo e(Session::get('error')); ?></div>
            <?php endif; ?>
                
            <form id="data_form" action="" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="dataID" value="<?php echo e($result->id); ?>">
            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="title_text">
                        <div class="title">Edit Task</div>
                        <div class="sub_title">Please fillup the form </div>
                    </div>
                </div>
                <div class="right_section">
                    <!-- <div class="purple_filled_btn">
                        <a href="#">Save</a>
                    </div> -->
                </div>
            </div>

            <div class="inner_boxes">

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Task Date</label>
                            <div class="error form_error" id="form-error-task_date"></div>
                            <input type="text" name="task_date" placeholder="Task Date" value="<?php echo e($result->task_date); ?>" disabled>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Patient Name</label>
                            <div class="error form_error" id="form-error-patient_fname"></div>
                            <input type="text" name="patient_fname" placeholder="Patient Name" value="<?php echo e($result->fname); ?> <?php echo e($result->mname); ?> <?php echo e($result->lname); ?>" disabled>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-12">
                        <div class="input_box">
                            <label>Remark</label>
                            <div class="error form_error" id="form-error-remark"></div>
                            <input type="text" name="remark" placeholder="Remark" value="<?php echo e($result->remark); ?>">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Attempts Done (If the value is 3 change status to No Call)</label>
                            <div class="error form_error" id="form-error-attempts_done"></div>
                            <input type="text" name="attempts_done" placeholder="Attempts Done" value="<?php echo e($result->attempts_done); ?>" readonly>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Status</label>
                            
                            <div class="error form_error" id="form-error-status"></div>
                            <select name="status" id="status">
                                <option value="">Select Status</option>
                                <option value="follow_up" <?php if($result->status=='follow_up'){ echo 'selected'; } ?>>Follow Up</option>
                                <option value="completed" <?php if($result->status=='completed'){ echo 'selected'; } ?>>Completed</option>
                                <option value="no_call" <?php if($result->status=='no_call'){ echo 'selected'; } ?>>No Call</option>
                            </select>                        
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <input type="submit" name="submit" id="submit" value="Save" class="btn btn-primary">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

            </div>
            </form>

            <!-- End inner_boxes -->

        </div>

    </div>
    <!-- /.row -->




<script type="text/javascript">
$(document).ready(function() {

    $("#data_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/tasks/storeRegisteredPatients",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                // window.location.reload(true);
                location.href="<?php echo URL::to('/'); ?>/gdppa/tasks/registered-patients-done";
            },
            error: function(data){
                var responseData = data.responseJSON;        
                if(responseData.error_type=='form'){
                    jQuery.each( responseData.errors, function( i, val ) {
                        $("#form-error-"+i).html(val);
                        $("#form-error-"+i).addClass('alert alert-danger');
                    });
                }
            }
        });

    }));


});
</script>
              
<?php $__env->stopSection(); ?>   
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\jairespi\resources\views/admin/tasks/edit-registered-patients.blade.php ENDPATH**/ ?>