<div class="row">

        <div class="my_panel form_box">
                
            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">Dispatch Details</div>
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
                            <label>Dispatch Date</label>
                            <div class="error form_error" id="form-error-dispatch_date"></div>
                            <input type="text" name="dispatch_date" placeholder="Dispatch Date" value="<?php echo e($result->dispatch_date); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Dispatch Via</label>
                            <div class="error form_error" id="form-error-dispatch_via"></div>
                            <input type="text" name="dispatch_via" placeholder="Dispatch Via" value="<?php echo e($result->dispatch_via); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>AWB No</label>
                            <div class="error form_error" id="form-error-awb_no"></div>
                            <input type="text" name="awb_no" placeholder="AWB No" value="<?php echo e($result->awb_no); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Delivery Date</label>
                            <div class="error form_error" id="form-error-delivery_date"></div>
                            <input type="text" name="delivery_date" placeholder="Delivery Date" value="<?php echo e($result->delivery_date); ?>">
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
            </div>

            <!-- End inner_boxes -->

        </div>

    </div>
    <!-- /.row --><?php /**PATH /var/www/jairespi/resources/views/admin/orders/dispatch_details.blade.php ENDPATH**/ ?>