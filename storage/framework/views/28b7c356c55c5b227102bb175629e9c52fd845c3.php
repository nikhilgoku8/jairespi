<div class="filter_box" id="filter_box">
        <div class="row">
            <div class="my_panel">
                <div class="inner_box ">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title">
                                Filter Data
                            </div>
                        </div>
                    </div>
                    <div class="filter_form">
                        <form id="filter_form" action="" method="POST">
                        <?php echo csrf_field(); ?>

                        <div class="col-sm-2">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_startDate"></div>
                                <input type="text" name="filter_startDate" placeholder="Start Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_endDate"></div>
                                <input type="text" name="filter_endDate" placeholder="End Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_uid"></div>
                                <input type="text" name="filter_uid" id="filter_uid" placeholder="Patient UID">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_status"></div>
                                <select name="filter_status" id="filter_status">
                                    <option value="">Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="completed">Completed</option>
                                    <option value="rescheduled">Rescheduled</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input_box">
                                <button type="submit" name="submit" id="submit" class="btn btn-primary">Search</button>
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
    $("#filter_form").on('submit',(function(e){
        e.preventDefault();

        $('button[type="submit"]').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/digital/filter",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                $(".details_table tbody").html(result.html);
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

    // $("#export_btn").on('click',(function(){
    //     var name = $("#filter_fname").val();
    //     var mobile = $("#filter_mobile").val();

    //     window.location.href = "<?php echo URL::to('/'); ?>/gdppa/abmmanagers/export?name="+name+"&mobile="+mobile;
    // }));

});
</script><?php /**PATH /var/www/jairespi/resources/views/admin/digital/filter.blade.php ENDPATH**/ ?>