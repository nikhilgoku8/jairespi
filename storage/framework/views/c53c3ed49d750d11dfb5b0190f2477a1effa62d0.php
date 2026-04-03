<div class="filter_box" id="filter_box">
        <div class="row">
            <div class="my_panel">
                <div class="inner_box ">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title">
                                Reject Patient
                            </div>
                        </div>
                    </div>
                    <div class="filter_form">
                        <form id="rejectPatient_form" action="" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="patient_id" value="<?php echo e($result->id); ?>">
                        <input type="hidden" name="patient_name" value="<?php echo e($result->fname); ?> <?php echo e($result->mname); ?> <?php echo e($result->lname); ?>">
                        <div class="col-sm-8">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-reject_reason"></div>
                                <input type="text" name="reject_reason" id="reject_reason" placeholder="Reason">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input_box">
                                <button type="submit" name="submit" id="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="clr"></div>
                </div>
                <!-- patients_filter_box end -->
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- patients_filter end -->


<script type="text/javascript">
$(document).ready(function() {

    $(".reject_option").on('click',(function(){
        $("#rejectPatient_form input").prop('disabled', false);
    }));

    $("#rejectPatient_form").on('submit',(function(e){
        e.preventDefault();

        $('button[type="submit"]').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/rejectPatient",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                window.location.reload(true);
            },
            complete: function(){
                $('button[type="submit"]').prop('disabled', false);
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
</script><?php /**PATH C:\laragon\www\jairespi\resources\views/admin/patients/reject_patient.blade.php ENDPATH**/ ?>