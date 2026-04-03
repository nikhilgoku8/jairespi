<?php $userType = Session::get('userType'); ?>

@extends('admin.layout.master')

@section('content')     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Digital</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/digital'); }}">Digital</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn"><a href="admin/digital">Back</a></div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <div class="row">

        <div class="my_panel form_box">

            @if(Session::has('success'))
                <div class="alert alert-success">{{Session::get('success')}}</div>
            @endif
            @if(Session::has('error'))
                <div class="alert alert-danger">{{Session::get('error')}}</div>
            @endif
                
            <form id="data_form" action="" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="dataID" value="{{ $result->id; }}">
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
                            <label>Appointment Date</label>
                            <div class="error form_error" id="form-error-appointment_date"></div>
                            <input type="text" name="appointment_date" placeholder="Date" value="{{ $result->appointment_date }}"  disabled>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Appointment time</label>
                            <div class="error form_error" id="form-error-appointment_time"></div>
                            <input type="text" name="appointment_time" placeholder="Time" value="{{ $result->appointment_time }}"  disabled>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Patient Name</label>
                            <div class="error form_error" id="form-error-patient_fname"></div>
                            <input type="text" name="patient_fname" placeholder="Patient Name" value="{{ $result->fname }} {{ $result->mname }} {{ $result->lname }}" disabled>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="clr"></div>
                </div>

                <!-- <div class="input_boxes">
                    <div class="col-sm-12">
                        <div class="input_box">
                            <label>Remark</label>
                            <div class="error form_error" id="form-error-remark"></div>
                            <input type="text" name="remark" placeholder="Remark" value="{{-- $result->remark --}}">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div> -->

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Status</label>
                            
                            <div class="error form_error" id="form-error-status"></div>
                            <select name="status" id="status" disabled>
                                <option value="">Select Status</option>
                                <option value="pending" <?php if($result->status=='pending'){ echo 'selected'; } ?>>Pending</option>
                                <option value="completed" <?php if($result->status=='completed'){ echo 'selected'; } ?>>Completed</option>
                                <option value="rescheduled" <?php if($result->status=='rescheduled'){ echo 'selected'; } ?>>Rescheduled</option>
                                <option value="cancelled" <?php if($result->status=='cancelled'){ echo 'selected'; } ?>>Cancelled</option>
                            </select>                        
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Remarks</label>
                            
                            <div class="error form_error" id="form-error-remarks"></div>
                            <input type="text" name="remarks" placeholder="Remarks" value="{{ $result->remarks ?? '' }}" disabled>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="clr"></div>
                </div>

                <div class="input_boxes" style="align-items: flex-end;">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Was video demonstration done on time?</label>
                            <div class="error form_error" id="form-error-demo_on_time"></div>
                            <select name="demo_on_time">
                                <option value="" selected disabled>Select</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Have you understood the technique which was demonstrated to you?</label>
                            <div class="error form_error" id="form-error-understood_technique"></div>
                            <select name="understood_technique">
                                <option value="" selected disabled>Select</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Were you asked to repeat the entire procedure?</label>
                            <div class="error form_error" id="form-error-repeat_procedure"></div>
                            <select name="repeat_procedure">
                                <option value="" selected disabled>Select</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Whether all your queries during the demonstration answered properly?</label>
                            <div class="error form_error" id="form-error-queries_answered"></div>
                            <select name="queries_answered">
                                <option value="" selected disabled>Select</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Overall satisfaction with the demonstration given by digital educator.</label>
                            <div class="error form_error" id="form-error-overall_satisfaction"></div>
                            <select name="overall_satisfaction">
                                <option value="" selected disabled>Select</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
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
        var apmt_type = 'digital';
        var apmt_date = $(this).val();

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/digital/getData_ApmtTimeSlots",
            data: {"_token":"{{ csrf_token() }}", "apmt_type":apmt_type, "apmt_date":apmt_date},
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
            url: "<?php echo URL::to('/'); ?>/gdppa/digital/storeFeedback",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/digital/completed";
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
              
@endsection   