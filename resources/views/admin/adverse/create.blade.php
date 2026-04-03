@extends('admin.layout.master')

@section('content')     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Adverse Events</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/adverse'); }}">Adverse Events</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <a href="gdppa/adverse">Back</a>
                    </div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <div class="row">

            <div class="my_panel form_box">
                <form id="data_form" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Add Event</div>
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
                                <label>Search by Patient UID </label>
                                <div class="error form_error" id="form-error-patient_uid"></div>
                                <input type="text" name="patient_uid" id="patient_uid" placeholder="Enter Patient UID">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>&nbsp;</label><div></div>                                
                                <a id="fetch_patient_btn" class="btn btn-primary">Search</a>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Patient</label>
                                <div class="error form_error" id="form-error-patient_name"></div>
                                @if(!empty($result->patient_id))
                                    <input type="hidden" name="patient_id" id="patient_id" value="{{ $result->patient_id }}">
                                    <input type="text" name="patient_name" id="patient_name" value="{{ $result->fname }} {{ $result->mname }} {{ $result->lname }}" readonly>
                                @else
                                    <input type="hidden" name="patient_id" id="patient_id" value="">
                                    <input type="text" name="patient_name" id="patient_name" placeholder="No Patient Selected" readonly>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Adverse Event Summary</label>
                                <div class="error form_error" id="form-error-summary"></div>
                                <select name="summary">
                                    <option value="" selected disabled>Adverse Event Summary</option>
                                    <option>Breaking of tablets</option>
                                    <option>Deceased</option>
                                    <option>Lack of efficacy</option>
                                    <option>Hospitalization</option>
                                    <option>Pregnancy</option>
                                    <option>Missed dose</option>
                                    <option>Others</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Event Awareness Date</label>
                                <div class="error form_error" id="form-error-event_awareness_date"></div>
                                <input type="text" name="event_awareness_date" placeholder="Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Event Reporting Date</label>
                                <div class="error form_error" id="form-error-event_reporting_date"></div>
                                <input type="text" name="event_reporting_date" placeholder="Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <!-- <label>Interaction Step</label>
                                <div class="error form_error" id="form-error-interaction_step"></div>
                                <select name="interaction_step">
                                    <option value="initial">Initial</option>
                                    <option value="followup">Followup</option>
                                </select> -->
                                <input type="hidden" name="interaction_step" value="initial">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Event Narrative</label>
                                <div class="error form_error" id="form-error-event_narrative"></div>
                                <textarea name="event_narrative" placeholder="Narrative"></textarea>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>PDF File</label>
                                <div class="error form_error" id="form-error-pdf_file1"></div>
                                <input type="file" name="pdf_file1">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <input type="submit" name="submit" id="submit" value="Submit for approval " class="btn btn-primary">
                                <div class="error form_error" id="form-error-submit"></div>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                </div>
                </form>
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
            url: "<?php echo URL::to('/'); ?>/gdppa/adverse/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/adverse";
            },
            error: function(data){
                var responseData = data.responseJSON;        
                if(responseData.error_type=='form'){
                    jQuery.each( responseData.errors, function( i, val ) {
                        $("#form-error-"+i).html(val);
                        $("#form-error-"+i).addClass('alert alert-danger');
                    });
                }else{
                    $("#form-error-submit").html(responseData.message);
                    $("#form-error-submit").addClass('alert alert-danger');
                }
            }
        });

    }));


    $("#fetch_patient_btn").on('click',(function(e){
        e.preventDefault();
        var patient_uid = $("#patient_uid").val();
        
        $.ajax({
            type: "POST",
            url: '<?php echo URL::to('/'); ?>/gdppa/adverse/fetchPatient',
            data: {"_token":"{{ csrf_token() }}", "patient_uid":patient_uid},
            dataType: 'json',
            success: function(response) {
                if(response.adverse_event){
                    var adverse_id = response.adverse_event.adverse_id;
                    location.href="{{ url('gdppa/adverse/edit/') }}/"+adverse_id;
                }else{
                    $("#patient_id").val(response.patient_id);
                    $("#patient_name").val(response.patient_name);
                }
            }
        });

    }));

});
</script>
            
@endsection    