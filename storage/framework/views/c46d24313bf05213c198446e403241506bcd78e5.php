<div class="filter_box" id="filter_box">
        <div class="row">
            <div class="my_panel">
                <div class="inner_box ">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title">
                                Filter Data
                            </div>
                        </div>
                    </div>
                    <div class="filter_form">
                        <form id="filter_form" action="" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_product"></div>
                                <select name="filter_product">
                                    <option value="">Select Product</option>
                                    <?php
                                    $i=1;
                                    foreach ($products as $row){
                                    ?>
                                        <option value="<?php echo $row->id; ?>"><?php echo $row->product_name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_vendor"></div>
                                <select name="filter_vendor">
                                    <option value="">Select Vendor</option>
                                    <?php
                                    $i=1;
                                    foreach ($vendors as $row){
                                    ?>
                                        <option value="<?php echo $row->id; ?>"><?php echo $row->vendor_name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_productBatchID"></div>
                                <input type="text" name="filter_productBatchID" placeholder="Product Batch ID" >
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input_box">
                                <button type="submit" name="submit" id="submit" class="btn btn-primary">Search</button>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="clr"></div>
                </div>
                <!-- patients_filter_box end -->
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- patients_filter end -->


<script type="text/javascript">
$(document).ready(function() {
    $("#filter_form").on('submit',(function(e){
        e.preventDefault();

        $('button[type="submit"]').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/productbatches/filter",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                $(".details_table tbody").html(result.html);
            },
            complete: function(){
                $('button[type="submit"]').prop('disabled', false);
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
</script><?php /**PATH /var/www/jairespi/resources/views/admin/productbatches/filter.blade.php ENDPATH**/ ?>