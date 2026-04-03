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
                                <div class="error form_error" id="form-error-filter_productName"></div>
                                <input type="text" name="filter_productName" placeholder="Product Name" >
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-filter_productCategory"></div>
                                <select name="filter_productCategory">
                                    <option value="">Select Category</option>
                                    <?php
                                    $i=1;
                                    foreach ($categories as $row){
                                        if($row->parent_id==0){
                                    ?>
                                            <option value="<?php echo $row->id; ?>"><?php echo $row->category; ?></option>
                                    <?php
                                            foreach($categories as $row_subcategories){
                                                if($row->id==$row_subcategories->parent_id){
                                    ?>
                                                    <option value="<?php echo $row_subcategories->id; ?>"><?php echo ' -- '.$row_subcategories->category; ?></option>
                                    <?php
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                </select>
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
                <!-- products_filter_box end -->
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- products_filter end -->


<script type="text/javascript">
$(document).ready(function() {
    $("#filter_form").on('submit',(function(e){
        e.preventDefault();

        $('button[type="submit"]').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/products/filter",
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
</script><?php /**PATH /var/www/jairespi/resources/views/admin/products/filter.blade.php ENDPATH**/ ?>