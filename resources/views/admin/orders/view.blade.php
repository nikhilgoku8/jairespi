@extends('admin.layout.master')

@section('content')     
    @php $userType = Session::get('userType'); @endphp
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">View Order Details</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/orders'); }}">Orders</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <span class="order_status">{{ $result->order_status }}</span>
                    @if(in_array($result->status, array('1','2')))
                        <div class="orange_filled_btn"><a id="cancelOrderBtn" data-id="{{ $result->order_ref_id; }}">Cancel Order</a></div>
                    @endif
                    @if(in_array($result->status, array('1')))
                        @if(in_array($userType, array('superadmin','manager')))
                            <div class="green_filled_btn"><a id="approveOrderBtn" data-id="{{ $result->order_ref_id; }}">Approve</a></div>
                        @endif                        
                    @endif
                    <div class="blue_filled_btn"><a onclick="history.back()">Back</a></div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <div class="row">

        <div class="my_panel form_box">
                
            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="title_text">
                        <div class="title">View Order</div>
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
                            <label>Order Date</label>
                            <div class="error form_error" id="form-error-created_by"></div>
                            <input type="text" name="created_by" placeholder="Date" value="{{ date('d-M-Y', strtotime($result->created_at)) }}">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Patient Name</label>
                            <div class="error form_error" id="form-error-fname"></div>
                            <input type="text" name="fname" placeholder="First Name" value="{{ $result->patient_fname }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Mobile</label>
                            <div class="error form_error" id="form-error-patient_mobile_no"></div>
                            <input type="text" name="patient_mobile_no" placeholder="Mobile" value="{{ $result->patient_mobile_no }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Mobile Alt No</label>
                            <div class="error form_error" id="form-error-patient_alt_mobile_no"></div>
                            <input type="text" name="patient_alt_mobile_no" placeholder="Mobile" value="{{ $result->patient_alt_mobile_no }}">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-12">
                        <div class="input_box">
                            <label>Delivery Address</label>
                            <div class="error form_error" id="form-error-patient_delivery_address"></div>
                            <textarea name="fname" placeholder="First Name" >{{ $result->patient_delivery_address }}</textarea>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Delivery City</label>
                            <div class="error form_error" id="form-error-patient_delivery_city_id"></div>
                            <input type="text" name="patient_delivery_city_id" placeholder="City" value="{{ $result->city }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Delivery State</label>
                            <div class="error form_error" id="form-error-patient_delivery_state_id"></div>
                            <input type="text" name="patient_delivery_state_id" placeholder="State" value="{{ $result->state }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Delivery Pincode</label>
                            <div class="error form_error" id="form-error-patient_delivery_pincode"></div>
                            <input type="text" name="patient_delivery_pincode" placeholder="Pincode" value="{{ $result->patient_delivery_pincode }}">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-12">
                        <div class="input_box">
                            <label>POP</label>
                            <div class="error form_error" id="form-error-patient_pop_id"></div>
                            <a href="{{ url('gdppa/pop/view/'.$result->patient_pop_id) }}" target="_blank">View</a>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>
                @if(!empty($doctor))
                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Doctor 
                            <!-- <a href="{{ url('gdppa/doctors/view/'.$result->doctor_id) }}" target="_blank">View</a> -->
                            </label>
                            <div class="error form_error" id="form-error-doctor_id"></div>
                            <input type="text" name="doctor_id" placeholder="Doctor" value="{{ $doctor->doctor_fname }}">
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="input_box">
                            <label>Doctor Address</label>
                            <div class="error form_error" id="form-error-doctor_address"></div>
                            <input type="text" name="doctor_address" placeholder="Doctor" value="{{ $doctor->doctor_address .', '. $doctor->doctor_city .', '. $doctor->doctor_state }}">.
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>
                @endif
                <div class="input_boxes">
                    <div class="col-sm-12">
                        <div class="input_box">
                            <label>Scheme 
                            <!-- <a href="{{ url('gdppa/doctors/view/'.$result->scheme_id) }}" target="_blank">View</a> -->
                            </label>
                            <div class="error form_error" id="form-error-scheme_id"></div>
                            <input type="text" name="scheme_id" placeholder="Scheme" value="{{ $result->scheme }}">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

            </div>

            <!-- End inner_boxes -->

        </div>

    </div>
    <!-- /.row -->

    @include('admin.orders.dispatch_details')

    @include('admin.orders.products_details')


<script type="text/javascript">
$(document).ready(function() {

    $("input").prop('disabled', true);
    $("select").prop('disabled', true);
    $("textarea").prop('disabled', true);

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

    $("#approveOrderBtn").on('click', function(){

        if (confirm('Are you sure want to approve the order?')) {
        
            var order_ref_id = $(this).data('id'); 

            $.ajax({
                type: "POST",
                url: "<?php echo URL::to('/'); ?>/gdppa/orders/approveOrder",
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