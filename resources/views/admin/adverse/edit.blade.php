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
                            <div class="title">Edit Adverse Events</div>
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
                                <label>Patient : {{ $result->patient_uid }}</label>
                                <div class="error form_error" id="form-error-patient_id"></div>
                                <input type="hidden" name="patient_id" value="{{ $result->patient_id }}">
                                <input type="text" name="patient_name" value="{{ $result->fname }} {{ $result->mname }} {{ $result->lname }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Adverse Event Summary</label>
                                <div class="error form_error" id="form-error-summary"></div>
                                <select name="summary">
                                    <option value="">Adverse Event Summary</option>
                                    <option @if($result->summary == 'Breaking of tablets') {{'selected'}} @endif>Breaking of tablets</option>
                                    <option @if($result->summary == 'Deceased') {{'selected'}} @endif>Deceased</option>
                                    <option @if($result->summary == 'Lack of efficacy') {{'selected'}} @endif>Lack of efficacy</option>
                                    <option @if($result->summary == 'Hospitalization') {{'selected'}} @endif>Hospitalization</option>
                                    <option @if($result->summary == 'Pregnancy') {{'selected'}} @endif>Pregnancy</option>
                                    <option @if($result->summary == 'Missed dose') {{'selected'}} @endif>Missed dose</option>
                                    <option @if($result->summary == 'Others') {{'selected'}} @endif>Others</option>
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
                                <input type="text" name="event_awareness_date" placeholder="Date" class="datepicker" value="{{ $result->event_awareness_date }}">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Event Reporting Date</label>
                                <div class="error form_error" id="form-error-event_reporting_date"></div>
                                <input type="text" name="event_reporting_date" placeholder="Date" class="datepicker" value="{{ $result->event_reporting_date }}">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Interaction Step</label>
                                <div class="error form_error" id="form-error-interaction_step"></div>
                                <select name="interaction_step">
                                    <option value="initial" @if($result->interaction_step == 'initial') {{'selected'}} @endif>Initial</option>
                                    <option value="followup" @if($result->interaction_step == 'followup') {{'selected'}} @endif>Followup</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Event Narrative</label>
                                <div class="error form_error" id="form-error-event_narrative"></div>
                                <textarea name="event_narrative" placeholder="Narrative">{{ $result->event_narrative }}</textarea>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>PDF File</label>
                                <div class="error form_error" id="form-error-pdf_file1"></div>
                                <a href="uploads/adverse/{{ $result->pdf_file1 }}" target="_blank">{{ $result->pdf_file1 }}</a>
                                <?php
                                if(strlen($result->pdf_file1)>15 && file_exists('uploads/adverse/'.$result->pdf_file1)){
                                    echo '<div class="file_exist_cont" id="pop_exist_cont_'.$result->id.'">';
                                        echo '<input type="hidden" name="pdf_file1_exist" id="pdf_file1_exist" value="'.$result->pdf_file1.'">';
                                        echo '<img src="admin/assets/images/docs.png" width="30">';
                                        echo '<span class="delete_icon delete_file" data-id="'.$result->id.'" data-file="'.$result->pdf_file1.'" data-field="pdf_file1"><i class="fa fa-minus-circle" aria-hidden="true"></i></span>';
                                    echo '</div>';

                                }else{
                                    echo '<input type="file" name="pdf_file1">';
                                }

                                ?>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <input type="submit" name="submit" id="submit" value="Submit for approval" class="btn btn-primary">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                </div>
                </form>
            </div>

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

                <form id="acknowledgement_form" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="dataID" value="{{ $result->id; }}">
                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Edit Adverse Acknowlegment</div>
                            <div class="sub_title">Please fillup the form </div>
                        </div>
                    </div>
                </div>

                <div class="inner_boxes">
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Acknowlegment ID</label>
                                <div class="error form_error" id="form-error-acknowledgement_id"></div>
                                <input type="text" name="acknowledgement_id" value="{{ $result->acknowledgement_id ?? '' }}">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Acknowledgement Date</label>
                                <div class="error form_error" id="form-error-acknowledgement_date"></div>
                                <input type="text" name="acknowledgement_date" class="datepicker" value="{{ $result->acknowledgement_date ?? '' }}">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Executive Name</label>
                                <div class="error form_error" id="form-error-executive_name"></div>
                                <input type="text" name="executive_name" placeholder="Autofilled" value="{{ $result->executive_name ?? '' }}" readonly>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Acknowledgement File</label>
                                <div class="error form_error" id="form-error-acknowledgement_file"></div>
                                <!-- @@if(strlen($result->acknowledgement_file)>15 && file_exists('uploads/adverse/acknowledgement/'.$result->acknowledgement_file)) -->
                                @if($result->acknowledgement_file)
                                    @if(strlen($result->acknowledgement_file)>15 && file_exists('uploads/adverse/acknowledgement/'.$result->acknowledgement_file))
                                    <a href="uploads/adverse/acknowledgement/{{ $result->acknowledgement_file }}" target="_blank">{{ $result->acknowledgement_file }}</a>
                                    @else
                                    {{ $result->acknowledgement_file }} &larr; This file is deleted.
                                    @endif
                                    <div class="file_exist_cont">
                                        <input type="hidden" name="acknowledgement_file_exist" id="acknowledgement_file_exist" value="{{$result->acknowledgement_file}}">
                                        <br>
                                        <label>Replace Acknowledgement File</label>
                                        <input type="file" name="acknowledgement_file">
                                    </div>
                                @else
                                    <input type="file" name="acknowledgement_file">
                                @endif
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
        </div>
    </div>


<script type="text/javascript">
$(document).ready(function() {

    $("#data_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html(" ");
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
                location.reload(true);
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

    $("#acknowledgement_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html(" ");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/adverse/storeAcknowledgement",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.reload(true);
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

    $(".delete_file").on('click',(function(){
        var data_id = $(this).data('id');
        var data_file = $(this).data('file');
        var data_field = $(this).data('field');

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/adverse/deleteFile",
            data: {"_token":"{{ csrf_token() }}",data_id:data_id,data_file:data_file,data_field:data_field},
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

    }));

});
</script>
            
@endsection    