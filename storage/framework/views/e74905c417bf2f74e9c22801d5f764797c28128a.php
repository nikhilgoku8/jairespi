<div class="export_box" id="export_box">
        <div class="row">
            <div class="my_panel">
                <div class="inner_box ">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title">
                                Export Data
                            </div>
                        </div>
                    </div>
                    <div class="export_form">
                        <form id="export_form" action="gdppa/adverse/export" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-export_startDate"></div>
                                <input type="text" name="export_startDate" placeholder="Start Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-export_endDate"></div>
                                <input type="text" name="export_endDate" placeholder="End Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-export_patientUID"></div>
                                <input type="text" name="export_patientUID" placeholder="Patient UID">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-export_adverseStatus"></div>
                                <select name="export_adverseStatus">
                                    <option value="">Select Status</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Approved">Approved</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input_box">
                                <button type="submit" id="export_btn" class="btn btn-info">Export</button>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="clr"></div>
                </div>
                <!-- export_box end -->
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- patients_filter end -->


<script type="text/javascript">
$(document).ready(function() {

    // $("#export_form").on('submit',(function(e){
    //     e.preventDefault();

    //     $('button[type="submit"]').prop('disabled', true);

    //     $.ajax({
    //         type: "POST",
    //         url: "<?php echo URL::to('/'); ?>/gdppa/patients/export",
    //         data:  new FormData(this),
    //         dataType: 'json',
    //         cache: false,
    //         contentType: false,
    //         processData: false,
    //         success: function(result) {
    //             $(".details_table tbody").html(result.html);
    //         },
    //         complete: function(){
    //             $('button[type="submit"]').prop('disabled', false);
    //         },
    //         error: function(data){
    //             var responseData = data.responseJSON;        
    //             if(responseData.error_type=='form'){
    //                 jQuery.each( responseData.errors, function( i, val ) {
    //                     $("#form-error-"+i).html(val);
    //                     $("#form-error-"+i).addClass('alert alert-danger');
    //                 });
    //             }
    //         }
    //     });

    // }));

    // $("#export_btn").on('click',(function(){
    //     var name = $("#filter_fname").val();
    //     var mobile = $("#filter_mobile").val();

    //     window.location.href = "<?php echo URL::to('/'); ?>/gdppa/doctors/export?name="+name+"&mobile="+mobile;
    // }));

});
</script><?php /**PATH /var/www/jairespi/resources/views/admin/adverse/export.blade.php ENDPATH**/ ?>