@extends('admin.layout.master')

@section('content')     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">ABM Managers</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/abm'); }}">ABM Managers</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <a href="gdppa/abm">Back</a>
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
                <input type="hidden" name="dataID" value="{{ $result->id; }}">
                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Edit AMB</div>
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
                        <div class="col-sm-8">
                            <div class="input_box">
                                <label>Manager</label>
                                <div class="error form_error" id="form-error-abm_manager_id"></div>
                                <select name="abm_manager_id" id="abm_manager_id">
                                    <option value="">Select Manager</option>
                                    <?php foreach ($managers as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->abm_manager_id==$row->id){ echo 'selected'; } ?>><?php echo $row->fname; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>ABM's Name</label>
                                <div class="error form_error" id="form-error-fname"></div>
                                <input type="text" name="fname" placeholder="Name" value="{{ $result->fname }}">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Mobile</label>
                                <div class="error form_error" id="form-error-mobile"></div>
                                <input type="text" name="mobile" placeholder="Mobile" value="{{ $result->mobile }}">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Email</label>
                                <div class="error form_error" id="form-error-email"></div>
                                <input type="text" name="email" placeholder="Email" value="{{ $result->email }}">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-8">
                            <div class="input_box">
                                <label>Address</label>
                                <div class="error form_error" id="form-error-address"></div>
                                <input type="text" name="address" placeholder="Address" value="{{ $result->address }}">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-8">
                            <div class="input_box">
                                <label>Associate Distributor</label>
                                <div class="error form_error" id="form-error-associate_distributor"></div>
                                <input type="text" name="associate_distributor" placeholder="Associate Distributor" value="{{ $result->associate_distributor }}">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>State</label>
                                <div class="error form_error" id="form-error-state_id"></div>
                                <select name="state_id" id="state_id">
                                    <option value="">Select State</option>
                                    <?php foreach ($states as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->state_id==$row->id){ echo 'selected'; } ?>><?php echo $row->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>City</label>
                                <div class="error form_error" id="form-error-city_id"></div>
                                <select name="city_id" id="city_id">
                                    <option value="">Select City</option>
                                    <?php foreach ($cities as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->city_id==$row->id){ echo 'selected'; } ?>><?php echo $row->name; ?></option>
                                    <?php } ?>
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
            url: "<?php echo URL::to('/'); ?>/gdppa/abm/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/abm/";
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


    $("#state_id").on('change', function(){
        
        var state_id = $(this).val();        

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/abm/getData_cities",
            data: {"_token":"{{ csrf_token() }}", "state_id":state_id},
            dataType: 'json',
            success: function(result) {
                $("#city_id option").remove();
                $("#city_id").append('<option value="">Select City</option>');
                jQuery.each( result, function( i, val ) {                    
                    $("#city_id").append('<option value="'+val['id']+'">'+val['name']+'</option>');
                });
            },
            error: function(data){
                
            }
        });

    });

});
</script>
            
@endsection    