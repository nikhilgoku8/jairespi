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
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_uid"></div>
                                <input type="text" name="filter_uid" placeholder="UID">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_startDate"></div>
                                <input type="text" name="filter_startDate" placeholder="Start Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_endDate"></div>
                                <input type="text" name="filter_endDate" placeholder="End Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_fname"></div>
                                <input type="text" name="filter_fname" placeholder="First Name">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_mobile"></div>
                                <input type="text" name="filter_mobile" placeholder="Mobile">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_fulfillment"></div>
                                <select name="filter_fulfillment">
                                    <option value="">Select fulfillment</option>
                                    <option value="Enrolled">Enrolled</option>
                                    <option value="Registered">Registered</option>
                                    <option value="WaitingApproval">Waiting Approval</option>
                                    <option value="Dropout">Dropout</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input_box">
                                <button type="submit" name="submit" id="submit" class="btn btn-primary">Search</button>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="countAjaxResult">
                                Result : <span id="countAjaxResult">0</span>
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
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/filter",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                var rowCount = $(".details_table tbody").html(result.html).find('tr.ajaxRow').length;
                $("#countAjaxResult").html(rowCount);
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

    $("#export_btn").on('click',(function(){
        var name = $("#filter_fname").val();
        var mobile = $("#filter_mobile").val();

        window.location.href = "<?php echo URL::to('/'); ?>/gdppa/doctors/export?name="+name+"&mobile="+mobile;
    }));

});
</script><?php /**PATH C:\laragon\www\jairespi\resources\views/admin/patients/filter.blade.php ENDPATH**/ ?>