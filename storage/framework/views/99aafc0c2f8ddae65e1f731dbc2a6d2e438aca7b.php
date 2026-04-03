<?php $userType = Session::get('userType'); ?>



<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Book Appointment</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/appointments/book/'.$result->patient_id)); ?>">Book</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn"><a href="gdppa/appointments">Back</a></div>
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
            <input type="hidden" name="patientID" value="<?php echo e($result->patient_id); ?>">
            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="title_text">
                        <div class="title">Book Appointment</div>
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
                            <label>Appointment Type</label>
                            
                            <div class="error form_error" id="form-error-appointment_type"></div>
                            <select name="appointment_type" id="appointment_type">

                                <option value="">Select Type</option>

                                <option value="device_demo">Device Demo</option>

                                <?php if(!empty($appointment_types->yoga_session) && $appointment_types->yoga_session=='yes'): ?>
                                <option value="yoga_session">Yoga Session</option>
                                <?php endif; ?>
                                <?php if(!empty($appointment_types->dietician) && $appointment_types->dietician=='yes'): ?>
                                <option value="dietician">Dietician</option>
                                <?php endif; ?>
                                <?php if(!empty($appointment_types->pulmonary_physiotherapist) && $appointment_types->pulmonary_physiotherapist=='yes'): ?>
                                <option value="pulmonary_physiotherapist">Pulmonary Physiotherapist</option>
                                <?php endif; ?>
                                <?php if(!empty($appointment_types->spirometry) && $appointment_types->spirometry=='yes'): ?>
                                <option value="spirometry">Spirometry</option>
                                <?php endif; ?>
                                <?php if(!empty($appointment_types->psychologist) && $appointment_types->psychologist=='yes'): ?>
                                <option value="psychologist">Psychologist</option>
                                <?php endif; ?>
                            </select>                        
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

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
                            <input type="text" name="appointment_date" id="appointment_date" placeholder="Date" class="appointment_datepicker">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Appointment Time</label>
                            <div class="error form_error" id="form-error-appointment_time"></div>
                            <select name="appointment_time" id="appointment_time">
                                <option value="">Select Time Slot</option>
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

    $("#appointment_date").on('change',(function(e){
        var appointment_date = $(this).val();
        var appointment_type = $("#appointment_type").val();

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/appointments/getData_timeSlots",
            data: {"_token":"<?php echo e(csrf_token()); ?>", "appointment_date":appointment_date, "appointment_type":appointment_type},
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
            url: "<?php echo URL::to('/'); ?>/gdppa/appointments/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/appointments";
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
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/appointments/book.blade.php ENDPATH**/ ?>