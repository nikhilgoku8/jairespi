<?php $userType = Session::get('userType'); ?>



<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Psychologist Calls</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/psychologist')); ?>">Psychologist Calls</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn"><a href="admin/psychologist">Back</a></div>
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
                        <div class="title">Edit</div>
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
                            <label>Patient Name</label>
                            <div class="error form_error" id="form-error-patient_fname"></div>
                            <input type="text" name="patient_fname" placeholder="Patient Name" value="<?php echo e($result->fname); ?> <?php echo e($result->mname); ?> <?php echo e($result->lname); ?> - <?php echo e($result->patient_uid); ?>" disabled>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Appointment Date</label>
                            <div class="error form_error" id="form-error-appointment_date"></div>
                            <input type="text" name="appointment_date" id="appointment_date" placeholder="Date" class="appointment_datepicker" value="<?php echo e($result->appointment_date); ?>" readonly>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Appointment Time</label>
                            <div class="error form_error" id="form-error-appointment_time"></div>
                            <select name="appointment_time" id="appointment_time" readonly>
                                <option value="<?php echo e($result->appointment_time); ?>"><?php echo e($result->appointment_time); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-12">
                        <div class="input_box">
                            <label>Chart File</label>
                            
                        </div>
                        <div class="input_box file_boxes">
                            <?php
                            if(strlen($result->chart_file1)>15 && file_exists('uploads/chart/'.$result->chart_file1)){
                            ?>
                                <div class="col-sm-4">
                                    <div class="file_box">
                                        <input type="hidden" name="chart_file1_exist" id="chart_file1_exist" value="<?php echo e($result->chart_file1); ?>">
                                        <a href="uploads/chart/<?php echo e($result->chart_file1); ?>" target="_blank"><img src="admin/assets/images/docs.png" width="30"> <?php echo e($result->chart_file1); ?></a>
                                        <span class="delete_icon2 delete_chart_file" data-id="<?php echo e($result->id); ?>" data-file="<?php echo e($result->chart_file1); ?>" data-field="chart_file1"></span>
                                    </div>
                                </div>
                            <?php
                            }else{
                                echo '<input type="file" name="chart_file1">';
                            }
                            ?>
                            <div class="clr"></div>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Patient Concern</label>
                            <div class="error form_error" id="form-error-patient_concern"></div>
                            <input type="text" name="patient_concern" id="patient_concern" placeholder="Patient Concern" value="<?php echo e($result->patient_concern); ?>" maxlength="300">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Intervention</label>
                            <div class="error form_error" id="form-error-intervention"></div>
                            <!-- <input type="text" value=""> -->
                            <textarea name="intervention" id="intervention" placeholder="Intervention" maxlength="1000"><?php echo e($result->intervention); ?></textarea>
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
                                <option value="pending" <?php if($result->status=='pending'){ echo 'selected'; } ?>>Pending</option>
                                <option value="completed" <?php if($result->status=='completed'){ echo 'selected'; } ?>>Completed</option>
                            </select>                        
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <input type="submit" name="submit" id="submit" value="Save" class="btn btn-primary" <?php if($result->status=='completed'){ echo 'disabled'; } ?>>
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

    $("#appointment_date").on('change',(function(e){
        var apmt_type = 'psychologist';
        var apmt_date = $(this).val();

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/psychologist/getData_ApmtTimeSlots",
            data: {"_token":"<?php echo e(csrf_token()); ?>", "apmt_type":apmt_type, "apmt_date":apmt_date},
            dataType: 'json',
            success: function(result) {
                $("#appointment_time option").remove();
                $("#appointment_time").append('<option value="">Select Time Slot</option>');
                jQuery.each( result, function( i, val ) {                    
                    $("#appointment_time").append('<option value="'+val['time_slot']+'">'+val['title']+'</option>');
                });
            },
            error: function(data){
                
            }
        });

    }));

    $("#data_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/psychologist/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/psychologist";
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


    $(".delete_chart_file").on('click',(function(){
        var data_id = $(this).data('id');
        var data_file = $(this).data('file');
        var data_field = $(this).data('field');

        if (confirm('Are you sure you want to delete these records?')) {
            $.ajax({
                type: "POST",
                url: "<?php echo URL::to('/'); ?>/gdppa/psychologist/deleteChartFile",
                data: {"_token":"<?php echo e(csrf_token()); ?>",data_id:data_id,data_file:data_file,data_field:data_field},
                dataType: 'json',
                success: function(result) {
                    location.reload(true);
                },
                error: function(data){
                    var responseData = data.responseJSON;     
                    jQuery.each( responseData.error.errors, function( i, val ) {
                        $("#form-error-"+i).html(val);
                    }); 
                }
            });
        }

    }));


});
</script>
              
<?php $__env->stopSection(); ?>   
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/psychologist/edit.blade.php ENDPATH**/ ?>