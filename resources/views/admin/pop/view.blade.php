@extends('admin.layout.master')

@section('content')     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">POP</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/pop'); }}">POP</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <a href="{{ url()->previous() }}">Back</a>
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

                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Edit POP</div>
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
                                <label>Patient</label>
                                <div class="error form_error" id="form-error-patient_id"></div>
                                <input type="hidden" name="patient_id" id="patient_id" value="{{ $result->patient_id }}">
                                <input type="text" name="patient_name" value="{{ $result->fname }} {{ $result->mname }} {{ $result->lname }}" disabled>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-6">
                            <div class="input_box">
                                <label>Rx</label>
                                <div class="error form_error" id="form-error-rx_id"></div>
                                <select name="rx_id" id="rx_id">
                                    <option value="">Select Rx</option>
                                    <?php foreach ($result_rx as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->rx_id==$row->id){ echo 'selected'; } ?>><?php echo $row->rx_file1; ?> (<?php echo date('d-M-Y', strtotime($row->rx_date)); ?>)</option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input_box">
                                <label>&nbsp;</label>
                                <div id="file_link"><a href="uploads/rx/<?php echo $row->rx_file1; ?>" target="_blank">View</a></div>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="rx_products_wrapper">
                        @foreach($pop_products as $product)
                        <div class="input_boxes">
                            <div class="col-sm-6">
                                <div class="input_box">
                                    <label>Rx Product {{ $loop->iteration }}</label>
                                    <div class="error form_error" id="form-error-rx_product_id_{{ $loop->iteration }}"></div>
                                    <input type="hidden" name="rx_product_id_{{ $loop->iteration }}" value="{{ $product->id }}">
                                    <input type="text" name="rx_product_name_{{ $loop->iteration }}" value="{{ $product->product_name }}" disabled>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input_box">
                                    <label>Quantity</label>
                                    <div class="error form_error" id="form-error-rx_qty_{{ $loop->iteration }}"></div>
                                    <input type="number" name="rx_qty_{{ $loop->iteration }}" placeholder="Quantity" min="0" value="{{ $product->product_qty }}">
                                </div>
                            </div>
                            <div class="clr"></div>
                        </div>
                        @endforeach
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>POP Date</label>
                                <div class="error form_error" id="form-error-pop_date"></div>
                                <input type="text" name="pop_date" placeholder="POP Date" class="datepicker" value="{{ $result->pop_date }}">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>POP File</label>
                                <div class="error form_error" id="form-error-pop_file1"></div>
                                <div class="input_box file_boxes">
                                <?php
                                if(!empty($result_pop_files) && count($result_pop_files) > 0){
                                    foreach ($result_pop_files as $pop_file){
                                ?>
                                        <div class="file_box">
                                            <a href="uploads/pop/{{ $pop_file->pop_file1 }}" target="_blank"><img src="admin/assets/images/docs.png" width="30"> {{ $pop_file->pop_file1 }}</a>
                                        </div>
                                <?php
                                    }
                                }else{
                                    echo '<em>No files found</em>';
                                }
                                ?>
                                <div class="clr"></div>
                            </div>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <!-- <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>POP Qty</label>
                                <div class="error form_error" id="form-error-pop_qty"></div>
                                <input type="number" name="pop_qty" placeholder="Qty" value="{{ $result->pop_qty }}">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Eligible Order Qty</label>
                                <div class="error form_error" id="form-error-order_qty"></div>
                                <input type="number" name="order_qty" id="order_qty" placeholder="Qty" value="{{ $result->order_qty }}">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div> -->

                    <!-- <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Scheme</label>
                                <div class="error form_error" id="form-error-offer_id"></div>
                                <select name="offer_id" id="offer_id">
                                    <option value="">Select Scheme</option>
                                    <?php foreach ($result_schemes as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->offer_id==$row->id){ echo 'selected'; } ?> ><?php echo $row->title; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div> -->

                    <?php if($result_product_qty_status == 'available'){ ?>
                        @if( in_array(Session::get('userType'), array('superadmin','manager')))
                        <div class="input_boxes">
                            <div class="col-sm-4">
                                <div class="input_box">
                                    <a <?php if($result->approval_status!='yes'){ ?> id="POPApprBtn" <?php }else{ echo 'disabled'; } ?> data-id="{{ $result->id; }}" class="btn btn-primary">Approve</a>
                                </div>
                            </div>
                            <div class="clr"></div>
                        </div>
                        @endif
                    <?php }else{ ?>
                        <div class="alert alert-danger">Stock not available</div>
                    <?php } ?>


                    
                </div>
            </div>

    </div>
    <!-- /.row -->


<script type="text/javascript">
$(document).ready(function() {

    $("input").prop('disabled', true);
    $("select").prop('disabled', true);

    $("#POPApprBtn").on('click', function(){
        
        var pop_id = $(this).data('id'); 
        var rx_id = $("#rx_id").val();
        var patient_id = $("#patient_id").val();
        var offer = $("#offer_id").find(":selected").text(); 
        var offer_id = $("#offer_id").find(":selected").val(); 
        var order_qty = $("#order_qty").val(); 

        //alert(pop_id+" "+patient_id+" "+offer+" "+offer_id);

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/pop/approve",
            data: {"_token":"{{ csrf_token() }}", "pop_id":pop_id, "rx_id":rx_id, "patient_id":patient_id,  "offer":offer, "offer_id":offer_id, "order_qty":order_qty},
            dataType: 'json',
            success: function(result) {
                window.location.reload(true);
            },
            error: function(data){
                
            }
        });

    });

});
</script>
            
@endsection    