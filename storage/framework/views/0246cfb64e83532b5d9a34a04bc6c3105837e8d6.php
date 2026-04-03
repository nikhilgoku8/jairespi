<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">POP</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/pop')); ?>">POP</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <?php if(!empty($result->patient_id)): ?>
                            <a href="gdppa/pop/patientDetails/<?php echo e($result->patient_id); ?>">Back</a>
                        <?php else: ?>
                            <a href="<?php echo e(url()->previous()); ?>">Back</a>
                        <?php endif; ?>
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
                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Add POP</div>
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

                    <?php if(empty($result->patient_id)): ?>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Search by Patient UID </label>
                                <div class="error form_error" id="form-error-patient_uid"></div>
                                <input type="text" name="patient_uid" id="patient_uid" placeholder="Enter Patient UID">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <a id="fetch_patient_btn" class="btn btn-primary">Search</a>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <?php endif; ?>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Patient</label>
                                <div class="error form_error" id="form-error-patient_id"></div>
                                <?php if(!empty($result->patient_id)): ?>
                                    <input type="hidden" name="patient_id" id="patient_id" value="<?php echo e($result->patient_id); ?>">
                                    <input type="text" name="patient_name" id="patient_name" value="<?php echo e($result->fname); ?> <?php echo e($result->mname); ?> <?php echo e($result->lname); ?>" disabled>
                                <?php else: ?>
                                    <input type="hidden" name="patient_id" id="patient_id" value="">
                                    <input type="text" name="patient_name" id="patient_name" placeholder="No Patient Selected" disabled>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-12">
                            <div class="input_box">
                                <label>Rx</label>
                                <div class="error form_error" id="form-error-rx_id"></div>
                                <select name="rx_id" id="rx_id">
                                    <option value="">Select Rx</option>
                                    <?php foreach ($result_rx as $row){ ?>
                                    <option value="<?php echo $row->id; ?>"><?php echo $row->rx_file1; ?> (<?php echo date('d-M-Y', strtotime($row->updated_at)); ?>)</option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="rx_products_wrapper">
                        
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>POP Date</label>
                                <div class="error form_error" id="form-error-pop_date"></div>
                                <input type="text" name="pop_date" placeholder="POP Date" class="datepicker">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>POP File</label>
                                <div class="error form_error" id="form-error-pop_file1"></div>
                                <input type="file" name="pop_file1">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Canister File</label>
                                <div class="error form_error" id="form-error-canister_file1"></div>
                                <input type="file" name="canister_file1">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <!-- <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>POP Qty</label>
                                <div class="error form_error" id="form-error-pop_qty"></div>
                                <input type="number" name="pop_qty" placeholder="Qty">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Eligible Order Qty</label>
                                <div class="error form_error" id="form-error-order_qty"></div>
                                <input type="number" name="order_qty" placeholder="Qty">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div> -->

                    <!-- <div class="input_boxes">
                        <div class="col-sm-12">
                            <div class="input_box">
                                <label>Scheme</label>
                                <div class="error form_error" id="form-error-offer_id"></div>
                                <select name="offer_id" id="offer_id">
                                    <option value="">Select Scheme</option>
                                    <?php //foreach ($result_schemes as $row){ ?>
                                    <option value="<?php //echo $row->id; ?>"><?php //echo $row->title; ?></option>
                                    <?php //} ?>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div> -->

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <input type="submit" name="submit" id="submit" value="Save " class="btn btn-primary">
                                <div class="error form_error" id="form-error-submit"></div>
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

        var patient_id = $("#patient_id").val();

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/pop/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/pop/patientDetails/"+patient_id;
            },
            error: function(data){
                var responseData = data.responseJSON;        
                if(responseData.error_type=='form'){
                    jQuery.each( responseData.errors, function( i, val ) {
                        $("#form-error-"+i).html(val);
                        $("#form-error-"+i).addClass('alert alert-danger');
                    });
                }else{
                    $("#form-error-submit").html(responseData.message);
                    $("#form-error-submit").addClass('alert alert-danger');
                }
            }
        });

    }));


    $("#rx_id").on('change',(function(e){
        e.preventDefault();
        var rx_file = $("#rx_id option:selected").data('file');
        if(rx_file != undefined){
            $("#file_link").html('<a href="uploads/rx/'+rx_file+'" target="_blank">View</a>');
        }
        // var _token = <?php echo e(csrf_token()); ?>;
        // console.log(_token);

        var rx_id = $("#rx_id option:selected").val();
        var _token = '<?php echo e(csrf_token()); ?>';
        // console.log(rx_id);

        var data = new FormData();
        data.append( '_token', _token );
        data.append( 'rx_id', rx_id );
        
        $.ajax({
            type: "POST",
            url: '<?php echo URL::to('/'); ?>/gdppa/pop/getData_productsByRx',
            data: data,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(response) {
                var rx_id = response[0].id;
                var response = response[0];
                var rxProducts = {};

                if(rx_id){
                    html = '';

                    for (var i = 1; i <= 5; i++) {
                        var productId = "rx_product_id_" + i;
                        var productName = "rx_product_" + i;
                        // rxProducts[productId] = "Value " + i;
                        rxProducts[productId] = response[productId];
                        rxProducts[productName] = response[productName];
                        // console.log(rxProducts[productId]);
                        // console.log(rxProducts[productId]);

                        // var rx_product_id_1 = response.rx_product_id_1;
                        if(rxProducts[productId] != '' && rxProducts[productId] != null){
                            // console.log(rx_product_id_1);
                            html+='\
                            <div class="input_boxes">\
                                <div class="col-sm-6">\
                                    <div class="input_box">\
                                        <label>Rx Product '+i+'</label>\
                                        <div class="error form_error" id="form-error-rx_product_id_'+i+'"></div>\
                                        <input type="hidden" name="rx_product_id_'+i+'" value="'+rxProducts[productId]+'">\
                                        <input type="text" name="rx_product_name_'+i+'" value="'+rxProducts[productName]+'" disabled>\
                                    </div>\
                                </div>\
                                <div class="col-sm-6">\
                                    <div class="input_box">\
                                        <label>Quantity</label>\
                                        <div class="error form_error" id="form-error-rx_qty_'+i+'"></div>\
                                        <input type="number" name="rx_qty_'+i+'" placeholder="Quantity" min="0">\
                                    </div>\
                                </div>\
                                <div class="clr"></div>\
                            </div>\
                            ';
                        }
                    }
                    

                    $('.rx_products_wrapper').html(html);
                }else{
                    $('.rx_products_wrapper').html('');
                }
                
                // console.log(rx_id+" success ");
                
            },
            error: function(data){
                // console.log("error"+data);
                $('.rx_products_wrapper').html('');
            }
        });

    }));


    $("#fetch_patient_btn").on('click',(function(e){
        e.preventDefault();
        var patient_uid = $("#patient_uid").val();
        
        $.ajax({
            type: "POST",
            url: '<?php echo URL::to('/'); ?>/gdppa/pop/fetchPatient',
            data: {"_token":"<?php echo e(csrf_token()); ?>", "patient_uid":patient_uid},
            dataType: 'json',
            success: function(response) {
                $("#patient_id").val(response.patient_id);
                $("#patient_name").val(response.patient_name);
            }
        });

    }));

});
</script>
            
<?php $__env->stopSection(); ?>    
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/pop/create.blade.php ENDPATH**/ ?>