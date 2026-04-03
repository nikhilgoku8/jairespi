@extends('admin.layout.master')

@section('content')     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Product Categories</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/productcategories'); }}">Product Categories</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <a href="gdppa/productcategories">Back</a>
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
                            <div class="title">Edit Category</div>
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
                                <label>Parent Category</label>
                                <div class="error form_error" id="form-error-parent_id"></div>
                                <select name="parent_id" id="parent_id">
                                    <option value="0">Select Category</option>
                                    <?php
                                    $i=1;
                                    foreach ($categories as $row){
                                        if($row->parent_id==0){
                                    ?>
                                            <option value="<?php echo $row->id; ?>" <?php if($result->parent_id==$row->id){ echo 'selected'; } ?>><?php echo $row->category; ?></option>
                                    <?php
                                            foreach($categories as $row_subcategories){
                                                if($row->id==$row_subcategories->parent_id){
                                    ?>
                                                    <option value="<?php echo $row_subcategories->id; ?>" <?php if($result->parent_id==$row_subcategories->id){ echo 'selected'; } ?>><?php echo ' -- '.$row_subcategories->category; ?></option>
                                    <?php
                                                }
                                            }
                                        }
                                    }
                                    ?>


                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Category</label>
                                <div class="error form_error" id="form-error-category"></div>
                                <input type="text" name="category" placeholder="Category" value="{{ $result->category; }}">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Status</label>
                                <div class="error form_error" id="form-error-status"></div>
                                <select name="status" id="status">
                                    <option value="">Select Status</option>
                                    <option value="s_act" <?php if($result->status=='s_act'){ echo 'selected'; } ?>>Active</option>
                                    <option value="s_deact" <?php if($result->status=='s_deact'){ echo 'selected'; } ?>>Inactive</option>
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
            url: "<?php echo URL::to('/'); ?>/gdppa/productcategories/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/productcategories/";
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