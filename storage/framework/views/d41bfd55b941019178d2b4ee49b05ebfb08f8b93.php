<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">POP</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/pop')); ?>">pop</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <?php if($result->for_approval==null){ ?>
                    <div class="orange_hollow_btn">
                        <a id="pop_send_approval_btn" data-id="<?php echo e($result->id); ?>">Submit for approval</a>
                    </div>
                    <?php } ?>
                    <div class="blue_filled_btn">
                        <a href="<?php echo e(url()->previous()); ?>">Back</a>
                    </div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <div class="row">

            <div class="my_panel form_box">

                <?php if(Session::has('success')): ?>
                    <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
                <?php endif; ?>
                <?php if(Session::has('error')): ?>
                    <div class="alert alert-danger"><?php echo e(Session::get('error')); ?></div>
                <?php endif; ?>

                <form id="data_form" action="" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="dataID" id="pop_id" value="<?php echo e($result->id); ?>">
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
                                <input type="hidden" name="patient_id" id="patient_id" value="<?php echo e($result->patient_id); ?>">
                                <input type="text" name="patient_name" value="<?php echo e($result->fname); ?> <?php echo e($result->mname); ?> <?php echo e($result->lname); ?>" disabled>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-6">
                            <div class="input_box">
                                <label>Rx</label>
                                <div class="error form_error" id="form-error-rx_id"></div>
                                <input type="hidden" name="rx_id" value="<?php echo e($result->rx_id); ?>">
                                <select name="rx_id" id="rx_id" disabled>
                                    <option value="">Select Rx</option>
                                    <?php foreach ($result_rx as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->rx_id==$row->id){ echo 'selected'; } ?>><?php echo $row->rx_file1; ?> (<?php echo date('d-M-Y', strtotime($row->rx_date)); ?>)</option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="rx_products_wrapper">
                        <?php $__currentLoopData = $pop_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="input_boxes">
                            <div class="col-sm-6">
                                <div class="input_box">
                                    <label>Rx Product <?php echo e($loop->iteration); ?></label>
                                    <div class="error form_error" id="form-error-rx_product_id_<?php echo e($loop->iteration); ?>"></div>
                                    <input type="hidden" name="rx_product_id_<?php echo e($loop->iteration); ?>" value="<?php echo e($product->id); ?>">
                                    <input type="text" name="rx_product_name_<?php echo e($loop->iteration); ?>" value="<?php echo e($product->product_name); ?>" disabled>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input_box">
                                    <label>Quantity</label>
                                    <div class="error form_error" id="form-error-rx_qty_<?php echo e($loop->iteration); ?>"></div>
                                    <input type="number" name="rx_qty_<?php echo e($loop->iteration); ?>" placeholder="Quantity" min="0" value="<?php echo e($product->product_qty); ?>">
                                </div>
                            </div>
                            <div class="clr"></div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>POP Date</label>
                                <div class="error form_error" id="form-error-pop_date"></div>
                                <input type="text" name="pop_date" placeholder="POP Date" class="datepicker" value="<?php echo e($result->pop_date); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-12">
                            <div class="input_box">
                                <label>POP File</label>
                            </div>
                            <div class="input_box file_boxes">
                                <?php
                                if(!empty($result_pop_files) && count($result_pop_files) > 0){
                                    foreach ($result_pop_files as $pop_file){
                                ?>
                                    <?php if(!empty($pop_file->pop_file1)): ?>
                                    <div class="col-sm-6">
                                        <div class="file_box">
                                            <a href="uploads/pop/<?php echo e($pop_file->pop_file1); ?>" target="_blank"><img src="admin/assets/images/docs.png" width="30"> <?php echo e($pop_file->pop_file1); ?></a>
                                            <div class="error form_error" id="form-error-pop_file1"></div>
                                            <input type="hidden" name="pop_file1_exist" value="<?php echo e($pop_file->pop_file1); ?>">
                                            <span class="delete_icon2 delete_file" data-id="<?php echo $pop_file->id; ?>" data-file="<?php echo $pop_file->pop_file1; ?>" data-field="pop_file1"></span>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <!-- <em>No files found</em> -->
                                    <div class="error form_error" id="form-error-pop_file1"></div>
                                    <div class="col-sm-3">
                                        <input type="file" name="pop_file1" id="pop_file1">
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="button" id="savePopFile" class="btn btn-info btn-outline">Add</button>
                                    </div>
                                    <div class="clr"></div>
                                    <?php endif; ?>
                                    <div class="clr"></div>
                                <?php
                                    }
                                }else{
                                ?>

                                <!-- <em>No files found</em> -->
                                <div class="error form_error" id="form-error-pop_file1"></div>
                                <div class="col-sm-3">
                                    <input type="file" name="pop_file1" id="pop_file1">
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="savePopFile" class="btn btn-info btn-outline">Add</button>
                                </div>
                                <div class="clr"></div>

                                <?php
                                }
                                ?>
                                <div class="clr"></div>
                            </div>
                            <!-- <div class="input_box">
                                <div class="error form_error" id="form-error-pop_file1"></div>
                                <div class="col-sm-3">
                                    <input type="file" name="pop_file1" id="pop_file1">
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="savePopFile" class="btn btn-info btn-outline">Add</button>
                                </div>
                                <div class="clr"></div>
                            </div> -->
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-12">
                            <div class="input_box">
                                <label>Canister File</label>
                                
                            </div>
                            <div class="input_box file_boxes">
                                <?php
                                if(strlen($result->canister_file1)>15 && file_exists('uploads/canister/'.$result->canister_file1)){
                                ?>
                                    <div class="col-sm-4">
                                        <div class="file_box">
                                            <input type="hidden" name="canister_file1_exist" id="canister_file1_exist" value="<?php echo e($result->canister_file1); ?>">
                                            <a href="uploads/canister/<?php echo e($result->canister_file1); ?>" target="_blank"><img src="admin/assets/images/docs.png" width="30"> <?php echo e($result->canister_file1); ?></a>
                                            <span class="delete_icon2 delete_canister_file" data-id="<?php echo e($result->id); ?>" data-file="<?php echo e($result->canister_file1); ?>" data-field="canister_file1"></span>
                                        </div>
                                    </div>
                                    <div class="clr"></div>
                                <?php
                                }else{
                                    echo '<input type="file" name="canister_file1">';
                                }
                                ?>
                                <div class="clr"></div>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <!-- <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>POP Qty</label>
                                <div class="error form_error" id="form-error-pop_qty"></div>
                                <input type="number" name="pop_qty" placeholder="Qty" value="<?php echo e($result->pop_qty); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Eligible Order Qty</label>
                                <div class="error form_error" id="form-error-order_qty"></div>
                                <input type="number" name="order_qty" placeholder="Qty" value="<?php echo e($result->order_qty); ?>">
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

                    <div class="input_boxes">
                        
                        <div class="col-sm-4">
                            <div class="input_box">
                                <input type="submit" name="submit" id="submit" value="Save" class="btn btn-primary">
                                <span id="form_notification" class="form_error"></span>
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
        $(".form_error").html(" ");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/pop/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.reload(true);
            },
            error: function(data){
                var responseData = data.responseJSON;        
                if(responseData.error_type=='form'){
                    jQuery.each( responseData.errors, function( i, val ) {
                        $("#form-error-"+i).html(val);
                        $("#form-error-"+i).addClass('alert alert-danger');
                    });
                }else{
                    $("#form_notification").html(responseData.message);
                    $("#form_notification").addClass('alert alert-danger');
                }
            }
        });

    }));

    // $("#rx_id").on('change',(function(e){
    //     e.preventDefault();
    //     var rx_file = $("#rx_id option:selected").data('file');
    //     if(rx_file != undefined){
    //         $("#file_link").html('<a href="uploads/rx/'+rx_file+'" target="_blank">View</a>');
    //     }
    // }));

    $("#savePopFile").on('click',(function(){

        var form_data = new FormData();

        form_data.append('_token', "<?php echo e(csrf_token()); ?>");

        var files = $('#pop_file1')[0].files[0];
        form_data.append('pop_file1',files);

        var pop_id = $("#pop_id").val();
        form_data.append('pop_id',pop_id);

        var patient_id = $("#patient_id").val();
        form_data.append('patient_id',patient_id);

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/pop/storePopFile",
            data: form_data,
            contentType: false,
            processData: false,
            success: function(response){
                location.reload(true);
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

    $(".delete_file").on('click',(function(){
        var data_id = $(this).data('id');
        var data_file = $(this).data('file');
        var data_field = $(this).data('field');

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/pop/deleteFile",
            data: {"_token":"<?php echo e(csrf_token()); ?>",data_id:data_id,data_file:data_file,data_field:data_field},
            dataType: 'json',
            success: function(result) {
                location.reload(true);
            },
            error: function(data){
                var responseData = data.responseJSON;     
                jQuery.each( responseData.error.errors, function( i, val ) {
                    $("#form-error-"+i).html(val);
                }); 
            }
        });

    }));

});
</script>
            
<?php $__env->stopSection(); ?>    
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/pop/edit.blade.php ENDPATH**/ ?>