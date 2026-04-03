<?php $userType = Session::get('userType'); ?>

@extends('admin.layout.master')

@section('content')     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Orders</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/orders'); }}">Orders</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    @if(in_array($result->status, array('1','2')))
                        <div class="orange_filled_btn"><a id="cancelOrderBtn" data-id="{{ $result->order_ref_id; }}">Cancel Order</a></div>
                    @endif
                    <div class="blue_filled_btn"><a href="{{ url()->previous() }}">Back</a></div>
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
                        <div class="title">Edit Order</div>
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
                            <label>Order ID</label>
                            <div class="error form_error" id="form-error-order_ref_id"></div>
                            <input type="text" name="order_ref_id" placeholder="Order ID" value="{{ $result->order_ref_id }}" disabled>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Patient Name</label>
                            <div class="error form_error" id="form-error-patient_fname"></div>
                            <input type="text" name="patient_fname" placeholder="Patient Name" value="{{ $result->patient_fname }}" disabled>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Dispatch Date</label>
                            <div class="error form_error" id="form-error-dispatch_date"></div>
                            <input type="text" name="dispatch_date" placeholder="Dispatch Date" value="{{ $result->dispatch_date }}" class="datepicker">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Dispatch Via</label>
                            <div class="error form_error" id="form-error-dispatch_via"></div>
                            <input type="text" name="dispatch_via" placeholder="Dispatch Via" value="{{ $result->dispatch_via }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>AWB No</label>
                            <div class="error form_error" id="form-error-awb_no"></div>
                            <input type="text" name="awb_no" placeholder="AWB No" value="{{ $result->awb_no }}">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                {{-- @if(in_array($result->status, array('1','2'))) --}}
                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Order Status</label>
                            
                            <div class="error form_error" id="form-error-status"></div>
                            <select name="status" id="status" @if(in_array($result->status, array('3'))) {{ 'disabled' }} @endif>
                                <option value="">Select Status</option>
                                <option value="1" <?php if($result->status==1){ echo 'selected'; } ?>>waiting</option>
                                <option value="2" <?php if($result->status==2){ echo 'selected'; } ?>>processing</option>
                                <option value="3" <?php if($result->status==3){ echo 'selected'; } ?>>dispatched</option>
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
                {{-- @endif --}}

            </div>
            </form>

            <!-- End inner_boxes -->

        </div>

    </div>
    <!-- /.row -->


    <div class="row" id="prescription">

            <div class="my_panel form_box">

                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="box_title style1">Delivery</div>
                    </div>
                </div>  

                <div class="inner_boxes">    

                    <div class="input_boxes">                    
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Delivery Date</label>
                                <div class="error form_error" id="form-error-delivery_date"></div>
                                <input type="text" name="delivery_date" placeholder="Delivery Date" value="{{ $result->delivery_date }}" class="datepicker" disabled>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Delivery Confirmation Through</label>
                                <div class="error form_error" id="form-error-delivery_confirmation_through"></div>
                                <input type="text" name="delivery_confirmation_through" placeholder="Delivery Confirmation Through" value="{{ $result->delivery_confirmation_through }}" disabled>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>   

                    <div class="input_boxes">                    
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Comment</label>
                                <div class="error form_error" id="form-error-delivery_comment"></div>
                                <input type="text" name="delivery_comment" placeholder="Delivery Comment" value="{{ $result->delivery_comment }}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Order Status</label>
                                <div class="error form_error" id="form-error-status"></div>
                                <select name="status" id="status" disabled>
                                    <option value="">Select Status</option>                                
                                    <option value="3" <?php if($result->status==3){ echo 'selected'; } ?>>delivered</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    
                </div>
                <!-- End inner_boxes -->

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
            url: "<?php echo URL::to('/'); ?>/gdppa/orders/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                window.location.reload(true);
                //location.href="<?php echo URL::to('/'); ?>/gdppa/orders/";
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


    $("#cancelOrderBtn").on('click', function(){

        if (confirm('Are you sure want to cancel the order?')) {
        
            var order_ref_id = $(this).data('id'); 

            $.ajax({
                type: "POST",
                url: "<?php echo URL::to('/'); ?>/gdppa/orders/cancelOrder",
                data: {"_token":"{{ csrf_token() }}", "order_ref_id":order_ref_id},
                dataType: 'json',
                success: function(result) {
                    window.location.reload(true);
                },
                error: function(data){
                    
                }
            });

        }

    });


});
</script>
            
@endsection    