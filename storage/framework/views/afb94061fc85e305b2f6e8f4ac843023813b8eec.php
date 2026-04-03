

<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Product Batches</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/productbatches')); ?>">Product Batches</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <a href="gdppa/productbatches">Back</a>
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
                <?php echo csrf_field(); ?>
                <input type="hidden" name="dataID" value="<?php echo e($result->id); ?>">
                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Edit Product Batch</div>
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
                                <label>Vendor</label>
                                <div class="error form_error" id="form-error-vendor_id"></div>
                                <select name="vendor_id" id="vendor_id">
                                    <option value="">Select Vendor</option>
                                    <?php foreach ($vendors as $row){ ?>
                                        <option value="<?php echo $row->id; ?>" <?php if($result->vendor_id==$row->id){ echo 'selected'; } ?>><?php echo $row->vendor_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Product</label>
                                <div class="error form_error" id="form-error-product_id"></div>
                                <select name="product_id" id="product_id">
                                    <option value="">Select Product</option>
                                    <?php foreach ($products as $row){ ?>
                                        <option value="<?php echo $row->id; ?>" <?php if($result->product_id==$row->id){ echo 'selected'; } ?>><?php echo $row->product_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Manufacture Date</label>
                                <div class="error form_error" id="form-error-manufacture_date"></div>
                                <input type="text" name="manufacture_date" class="datepicker" placeholder="Date" value="<?php echo e($result->manufacture_date); ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Best Before Date</label>
                                <div class="error form_error" id="form-error-best_before_date"></div>
                                <input type="text" name="best_before_date" class="datepicker" placeholder="Date" value="<?php echo e($result->best_before_date); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Batch ID</label>
                                <div class="error form_error" id="form-error-batch_id"></div>
                                <input type="text" name="batch_id" placeholder="Batch ID" value="<?php echo e($result->batch_id); ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>QTY</label>
                                <div class="error form_error" id="form-error-qty"></div>
                                <input type="number" name="qty" value="<?php echo e($result->qty); ?>" min="0">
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
            url: "<?php echo URL::to('/'); ?>/gdppa/productbatches/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/productbatches/";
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
            
<?php $__env->stopSection(); ?>    
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/productbatches/edit.blade.php ENDPATH**/ ?>