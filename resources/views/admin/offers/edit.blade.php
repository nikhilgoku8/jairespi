@extends('admin.layout.master')

@section('content')     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Offers</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/offers'); }}">Offers</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <a href="gdppa/offers">Back</a>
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
                            <div class="title">Edit Vendor</div>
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
                        <div class="col-sm-12">
                            <div class="input_box">
                                <label>Title</label>
                                <div class="error form_error" id="form-error-title"></div>
                                <input type="text" name="title" id="title"  value="{{ $result->title; }}">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>On Buy Product</label>
                                <div class="error form_error" id="form-error-buy_product_id"></div>
                                <select name="buy_product_id" id="buy_product_id">
                                    <option value="">Select Product</option>
                                    <?php foreach ($products as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->buy_product_id==$row->id){ echo 'selected'; } ?>><?php echo $row->product_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Qty</label>
                                <div class="error form_error" id="form-error-buy_product_qty"></div>
                                <input type="number" min="0" name="buy_product_qty" id="buy_product_qty" value="{{ $result->buy_product_qty; }}" >
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Get Free Product 1</label>
                                <div class="error form_error" id="form-error-get_product_1_id"></div>
                                <select name="get_product_1_id" id="get_product_1_id">
                                    <option value="">Select Product</option>
                                    <?php foreach ($products as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->get_product_1_id==$row->id){ echo 'selected'; } ?>><?php echo $row->product_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Get Free Qty</label>
                                <div class="error form_error" id="form-error-get_product_1_qty"></div>
                                <input type="number" min="0" name="get_product_1_qty" id="get_product_1_qty" value="{{ $result->get_product_1_qty; }}" >
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Max Qty</label>
                                <div class="error form_error" id="form-error-max_product_1_qty"></div>
                                <input type="number" min="0" name="max_product_1_qty" id="max_product_1_qty" value="{{ $result->max_product_1_qty; }}" >
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Get Free Product 2</label>
                                <div class="error form_error" id="form-error-get_product_2_id"></div>
                                <select name="get_product_2_id" id="get_product_2_id">
                                    <option value="0">Select Product</option>
                                    <?php foreach ($products as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->get_product_2_id==$row->id){ echo 'selected'; } ?>><?php echo $row->product_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Get Free Qty</label>
                                <div class="error form_error" id="form-error-get_product_2_qty"></div>
                                <input type="number" min="0" name="get_product_2_qty" id="get_product_2_qty" value="{{ $result->get_product_2_qty; }}" >
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Max Qty</label>
                                <div class="error form_error" id="form-error-max_product_2_qty"></div>
                                <input type="number" min="0" name="max_product_2_qty" id="max_product_2_qty" value="{{ $result->max_product_2_qty; }}" >
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Get Free Product 3</label>
                                <div class="error form_error" id="form-error-get_product_3_id"></div>
                                <select name="get_product_3_id" id="get_product_3_id">
                                    <option value="0">Select Product</option>
                                    <?php foreach ($products as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->get_product_3_id==$row->id){ echo 'selected'; } ?>><?php echo $row->product_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Get Free Qty</label>
                                <div class="error form_error" id="form-error-get_product_3_qty"></div>
                                <input type="number" min="0" name="get_product_3_qty" id="get_product_3_qty" value="{{ $result->get_product_3_qty; }}" >
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Max Qty</label>
                                <div class="error form_error" id="form-error-max_product_3_qty"></div>
                                <input type="number" min="0" name="max_product_3_qty" id="max_product_1_qty" value="{{ $result->max_product_3_qty; }}" >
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
            url: "<?php echo URL::to('/'); ?>/gdppa/offers/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/offers/";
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