@extends('admin.layout.master')

@section('content')

<div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Patient Offers - {{ $patient_info->fname }} {{ $patient_info->mname }} {{ $patient_info->lname }} - {{ $patient_info->uid }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/patients'); }}">Patients</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    
                    
                    <div class="blue_filled_btn"><a href="{{ url()->previous() }}">Back</a></div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

<div class="row" id="patient_offers">

        <div class="my_panel form_box">
                
                @if(Session::has('success'))
                    <div class="alert alert-success">{{Session::get('success')}}</div>
                @endif
                @if(Session::has('error'))
                    <div class="alert alert-danger">{{Session::get('error')}}</div>
                @endif



            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">Offers</div>
                </div>
                <div class="right_section">
                    <div class="purple_hollow_btn">
                        <!-- <a href="@{{ url('gdppa/offers/book/'.$available_offers->id) }}" target="_blank">Book New</a> -->
                    </div>
                </div>
            </div>
            <!-- @{{$usedOfferProducts}} -->
            <div class="details_table">
                <div class="col-lg-12">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-1">Product Id</th>
                                <th class="col-sm-2">Product Name</th>
                                <th class="col-sm-1 center">Total Purchased Qty</th>
                                <th class="col-sm-1 center">Already Availed Qty for Offer</th>
                                <th class="col-sm-1 center">Available Qty for Offer</th>
                                <th class="col-sm-3 center">Product Offers</th>
                                <th class="col-sm-1 center">Offer Qty/Order Qty</th>
                                <!-- <th class="col-sm-3 center">Qty for Offer</th> -->
                                <th class="col-sm-2 action">ACTION</th>
                            </tr>
                            <?php
                            if(!empty($available_offers) && $available_offers->count() > 0){
                               foreach ($available_offers as $row){
                            ?>
                            <tr>
                                <td>{{ $row->product_id }}</td>
                                <td>{{ $row->product_name }}</td>
                                <td class="center">{{ $row->total_product_qty }}</td>
                                <td class="center">
                                @if( $usedOfferProducts->count() > 0 )
                                    @foreach($usedOfferProducts as $availedproduct)
                                        @if($availedproduct->buy_product_id == $row->product_id)
                                        {{ $availedproduct->qty_availed_for_offer }}
                                        @endif
                                    @endforeach
                                @else
                                0
                                @endif
                                </td>
                                <td class="center">
                                @if( $usedOfferProducts->count() > 0 )
                                    @foreach($usedOfferProducts as $availedproduct)
                                        @if($availedproduct->buy_product_id == $row->product_id)
                                        {{ $row->total_product_qty - $availedproduct->qty_availed_for_offer }}
                                        @endif
                                    @endforeach
                                @else
                                {{$row->total_product_qty}}
                                @endif
                                </td>
                                <!-- <td class="center">{{ $row->product_offer_title }}</td> -->
                                <td>
                                    <div class="error form_error" id="form-error-offer_{{ $row->product_id }}"></div>
                                    <select name="offer_{{ $row->product_id }}">
                                        @foreach($all_offers as $offer_row)
                                            @if($offer_row->buy_product_id == $row->product_id)
                                            <option value="{{ $offer_row->id }}">{{ $offer_row->title }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <div class="error form_error" id="form-error-order_qty_{{ $row->product_id }}"></div>
                                    <input type="number" name="order_qty_{{ $row->product_id }}" min="1" max="9" maxlength="1" value="1">
                                </td>
                                <td class="orange_filled_btn">
                                    <button type="button" class="place_order" data-patient_id="{{ $patient_info->id }}" data-product_id="{{ $row->product_id }}" data-product_name="{{ $row->product_name }}">Place Order</button>
                                </td>
                            </tr>
                            <?php
                               }
                            }else{
                            ?>
                            <tr>
                                <th colspan="5">No Applicable Offers</th>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="clr"></div>
            </div>

        </div>

    </div>
    <!-- /.row -->

<script>
    
$(".place_order").on('click', function(){
        
    var patient_id = $(this).data('patient_id'); 
    var product_id = $(this).data('product_id'); 
    var product_name = $(this).data('product_name');
    var offer = $("[name='offer_"+product_id+"'] option:selected").text();
    var offer_id = $("[name='offer_"+product_id+"'] option:selected").val();
    var order_qty = $("[name='order_qty_"+product_id+"']").val();
    
    // console.log();
    if (confirm('Are you sure you want to place order?')) {
        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/orders/placeOrder",
            data: {"_token":"{{ csrf_token() }}", "patient_id":patient_id, "product_id":product_id, "product_name":product_name, "offer":offer, "offer_id":offer_id, "order_qty":order_qty},
            dataType: 'json',
            success: function(result) {
                window.location.reload(true);
            },
            error: function(data){
                var responseData = data.responseJSON;
                if(responseData.error_type=='form'){
                    jQuery.each( responseData.errors, function( i, val ) {
                        $("#form-error-"+i+"_"+product_id).html(val);
                        $("#form-error-"+i+"_"+product_id).addClass('alert alert-danger');
                    });
                }
            }
        });
    };
    

});

</script>

@endsection