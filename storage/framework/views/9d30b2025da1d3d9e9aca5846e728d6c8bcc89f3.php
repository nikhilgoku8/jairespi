<?php $__env->startSection('content'); ?>

<div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Patient Offers - <?php echo e($patient_info->fname); ?> <?php echo e($patient_info->mname); ?> <?php echo e($patient_info->lname); ?> - <?php echo e($patient_info->uid); ?></h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/patients')); ?>">Patients</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    
                    
                    <div class="blue_filled_btn"><a href="<?php echo e(url()->previous()); ?>">Back</a></div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

<div class="row" id="patient_offers">

        <div class="my_panel form_box">
                
                <?php if(Session::has('success')): ?>
                    <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
                <?php endif; ?>
                <?php if(Session::has('error')): ?>
                    <div class="alert alert-danger"><?php echo e(Session::get('error')); ?></div>
                <?php endif; ?>



            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">Offers</div>
                </div>
                <div class="right_section">
                    <div class="purple_hollow_btn">
                        <!-- <a href="{{ url('gdppa/offers/book/'.$available_offers->id) }}" target="_blank">Book New</a> -->
                    </div>
                </div>
            </div>
            <!-- {{$usedOfferProducts}} -->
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
                                <td><?php echo e($row->product_id); ?></td>
                                <td><?php echo e($row->product_name); ?></td>
                                <td class="center"><?php echo e($row->total_product_qty); ?></td>
                                <td class="center">
                                <?php if( $usedOfferProducts->count() > 0 ): ?>
                                    <?php $__currentLoopData = $usedOfferProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $availedproduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($availedproduct->buy_product_id == $row->product_id): ?>
                                        <?php echo e($availedproduct->qty_availed_for_offer); ?>

                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                0
                                <?php endif; ?>
                                </td>
                                <td class="center">
                                <?php if( $usedOfferProducts->count() > 0 ): ?>
                                    <?php $__currentLoopData = $usedOfferProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $availedproduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($availedproduct->buy_product_id == $row->product_id): ?>
                                        <?php echo e($row->total_product_qty - $availedproduct->qty_availed_for_offer); ?>

                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                <?php echo e($row->total_product_qty); ?>

                                <?php endif; ?>
                                </td>
                                <!-- <td class="center"><?php echo e($row->product_offer_title); ?></td> -->
                                <td>
                                    <div class="error form_error" id="form-error-offer_<?php echo e($row->product_id); ?>"></div>
                                    <select name="offer_<?php echo e($row->product_id); ?>">
                                        <?php $__currentLoopData = $all_offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer_row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($offer_row->buy_product_id == $row->product_id): ?>
                                            <option value="<?php echo e($offer_row->id); ?>"><?php echo e($offer_row->title); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </td>
                                <td>
                                    <div class="error form_error" id="form-error-order_qty_<?php echo e($row->product_id); ?>"></div>
                                    <input type="number" name="order_qty_<?php echo e($row->product_id); ?>" min="1" max="9" maxlength="1" value="1">
                                </td>
                                <td class="orange_filled_btn">
                                    <button type="button" class="place_order" data-patient_id="<?php echo e($patient_info->id); ?>" data-product_id="<?php echo e($row->product_id); ?>" data-product_name="<?php echo e($row->product_name); ?>">Place Order</button>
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
            data: {"_token":"<?php echo e(csrf_token()); ?>", "patient_id":patient_id, "product_id":product_id, "product_name":product_name, "offer":offer, "offer_id":offer_id, "order_qty":order_qty},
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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/patients/offers.blade.php ENDPATH**/ ?>