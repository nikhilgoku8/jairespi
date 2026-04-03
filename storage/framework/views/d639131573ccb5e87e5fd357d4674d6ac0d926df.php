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
                    <div class="blue_filled_btn"><a href="gdppa/patients">Back</a></div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->



    <div class="row" id="prescription">

        <div class="my_panel form_box">

            <?php if(Session::has('dropout_success')): ?>
                <div class="alert alert-success"><?php echo e(Session::get('dropout_success')); ?></div>
            <?php endif; ?>
            <?php if(Session::has('dropout_error')): ?>
                <div class="alert alert-danger"><?php echo e(Session::get('dropout_error')); ?></div>
            <?php endif; ?>

            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">Dropout</div>
                </div>
            </div>
                
            <!-- Start inner_boxes -->
            <form id="dropout_form" action="" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="patient_id" value="<?php echo e($result->id); ?>">    
            <input type="hidden" name="patient_name" value="<?php echo e($result->fname); ?> <?php echo e($result->mname); ?> <?php echo e($result->lname); ?>">    

            <div class="inner_boxes">    

                <div class="input_boxes">
                    <div class="col-sm-12">
                        <div class="input_box">
                            <label>Patient UID</label>
                            <input type="text" value="<?php if(!empty($result->uid)){ echo $result->uid; } ?>" disabled>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Dropout Reason</label>
                            <div class="error form_error" id="form-error-dropout_reason"></div>
                            <select name="dropout_reason" id="dropout_reason" disabled>
                                <option value="">Select Reason</option>
                                <?php foreach ($dropout_reasons as $row){ ?>
                                <option value="<?php echo $row->id; ?>" <?php if($result->dropout_reason_id==$row->id){ echo 'selected'; } ?>><?php echo $row->reason; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-9">
                        <div class="input_box">
                            <label>Dropout Remark</label>
                            <div class="error form_error" id="form-error-dropout_remark"></div>
                            <input type="text" name="dropout_remark" placeholder="Dropout Remark" value="<?php if(!empty($result->dropout_remark)){ echo $result->dropout_remark; } ?>" disabled>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Dropout Status</label>
                            <div class="error form_error" id="form-error-dropout_approval"></div>
                            <select name="dropout_approval" id="dropout_approval" >
                                <option value="">Select Status</option>
                                <option value="approved" <?php if($result->dropout_approval=='approved'){ echo 'selected'; } ?>>Approved</option>
                                <option value="rejected" <?php if($result->dropout_approval=='rejected'){ echo 'selected'; } ?>>Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-9">
                        <div class="input_box">
                            <label>Reject Remark (Optional)</label>
                            <div class="error form_error" id="form-error-dropout_reject_remark"></div>
                            <input type="text" name="dropout_reject_remark" placeholder="Reject Remark" value="<?php if(!empty($result->dropout_reject_remark)){ echo $result->dropout_reject_remark; } ?>">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="input_box">
                            <input type="submit" name="submit" id="submit" value="Update" class="btn btn-danger">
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

    $("#dropout_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/dropout",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                window.location.reload(true);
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
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/patients/dropout.blade.php ENDPATH**/ ?>