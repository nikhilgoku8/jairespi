<?php $userType = Session::get('userType'); ?>



<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Orders</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/orders')); ?>">Orders</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <?php if(in_array($result->status, array('1','2'))): ?>
                        <div class="orange_filled_btn"><a id="cancelOrderBtn" data-id="<?php echo e($result->order_ref_id); ?>">Cancel Order</a></div>
                    <?php endif; ?>
                    <div class="blue_filled_btn"><a href="<?php echo e(url()->previous()); ?>">Back</a></div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->


    <?php if(in_array($userType, array('superadmin','manager','executive'))){ ?>

        <div class="row" id="prescription">

            <div class="my_panel form_box">

                <?php if(Session::has('delivery_success')): ?>
                    <div class="alert alert-success"><?php echo e(Session::get('delivery_success')); ?></div>
                <?php endif; ?>
                <?php if(Session::has('delivery_error')): ?>
                    <div class="alert alert-danger"><?php echo e(Session::get('delivery_error')); ?></div>
                <?php endif; ?>

                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="box_title style1">Delivery</div>
                    </div>
                </div>
                    
                <!-- Start inner_boxes -->
                <form id="delivery_form" action="" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="patient_id" value="<?php echo e($result->id); ?>">   
                <input type="hidden" name="order_ref_id" value="<?php echo e($result->order_ref_id); ?>">   

                <div class="inner_boxes">    

                    <div class="input_boxes">                    
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Delivery Date</label>
                                <div class="error form_error" id="form-error-delivery_date"></div>
                                <input type="text" name="delivery_date" placeholder="Delivery Date" value="<?php echo e($result->delivery_date); ?>" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Delivery Confirmation Through</label>
                                <div class="error form_error" id="form-error-delivery_confirmation_through"></div>
                                <input type="text" name="delivery_confirmation_through" placeholder="Delivery Confirmation Through" value="<?php echo e($result->delivery_confirmation_through); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>   

                    <div class="input_boxes">                    
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Comment</label>
                                <div class="error form_error" id="form-error-delivery_comment"></div>
                                <input type="text" name="delivery_comment" placeholder="Delivery Comment" value="<?php echo e($result->delivery_comment); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Order Status</label>
                                <div class="error form_error" id="form-error-status"></div>
                                <select name="status" id="status">
                                    <option value="">Select Status</option>                                
                                    <option value="4" <?php if($result->status==4){ echo 'selected'; } ?>>delivered</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    
                    <?php if(!in_array($result->status, array('4'))): ?>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <input type="submit" name="submit" id="submit" value="Save" class="btn btn-primary">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <?php endif; ?>
                    
                </div>
                </form>
                <!-- End inner_boxes -->

            </div>

        </div>
        <!-- /.row -->

    <?php } ?>


<script type="text/javascript">
$(document).ready(function() {


    $("#delivery_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/orders/updateDelivery",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                window.location.reload(true);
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
                data: {"_token":"<?php echo e(csrf_token()); ?>", "order_ref_id":order_ref_id},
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
            
<?php $__env->stopSection(); ?>    
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/orders/editDelivery.blade.php ENDPATH**/ ?>