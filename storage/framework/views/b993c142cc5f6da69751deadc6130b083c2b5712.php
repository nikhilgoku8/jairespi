<div class="row" id="prescription">

        <div class="my_panel form_box">

            <?php if(Session::has('rx_success')): ?>
                <div class="alert alert-success"><?php echo e(Session::get('rx_success')); ?></div>
            <?php endif; ?>
            <?php if(Session::has('rx_error')): ?>
                <div class="alert alert-danger"><?php echo e(Session::get('rx_error')); ?></div>
            <?php endif; ?>

            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">Prescription Details</div>
                </div>
                <div class="right_section">
                    <div class="purple_hollow_btn">
                        <a id="add_rx_btn">Add New</a>
                    </div>
                    <div class="orange_filled_btn">
                        <a id="delete_rx_records">Bulk Delete</a>
                    </div>
                </div>
            </div>
                
            <!-- Start inner_boxes -->
            <form id="prescription_form" action="" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="patientID" value="<?php echo e($result->id); ?>">    

            <div class="inner_boxes" id="add_rx_form">    

                <div class="input_boxes">
                    <div class="col-sm-2">
                        <div class="input_box">
                            <label>RX Date</label>
                            <div class="error form_error" id="form-error-rx_date"></div>
                            <input type="text" name="rx_date" placeholder="RX Date" class="datepicker">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Document</label>
                            <div class="error form_error" id="form-error-rx_file1"></div>
                            <input type="file" name="rx_file1">
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="input_box">
                            <label>HCP Recommended</label>
                            <div class="error form_error" id="form-error-hcp"></div>
                            <div class="checkbox">
                                <input type="checkbox" name="yoga_session" id="yoga_session" value="yes">
                                <label for="yoga_session">Yoga Session</label>

                                <input type="checkbox" name="dietician" id="dietician" value="yes">
                                <label for="dietician">Dietician</label>

                                <input type="checkbox" name="pulmonary_physiotherapist" id="pulmonary_physiotherapist" value="yes">
                                <label for="pulmonary_physiotherapist">Pulmonary Physiotherapist</label>

                                <input type="checkbox" name="spirometry" id="spirometry" value="yes">
                                <label for="spirometry">Spirometry</label>

                                <input type="checkbox" name="psychologist" id="psychologist" value="yes">
                                <label for="psychologist">Psychologist</label>
                            </div>
                        </div>
                    </div>
                    <!----Product 1----->
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Product 1</label>
                            <div class="error form_error" id="form-error-rx_product_id_1"></div>
                            <select name="rx_product_id_1" id="rx_product_id_1">
                                <option value="">Select Product</option>
                                <?php foreach ($products as $product){ ?>
                                <option value="<?php echo $product->id; ?>"><?php echo $product->product_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Validity</label>
                            <div class="error form_error" id="form-error-rx_validity_1"></div>
                            <input type="number" min="0" name="rx_validity_1" placeholder="Days">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Dosage</label>
                            <div class="error form_error" id="form-error-rx_dosage_1"></div>
                            <input type="number" min="0" name="rx_dosage_1" placeholder="Number">
                        </div>
                    </div>

                    <!----Product 2----->
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Product 2</label>
                            <div class="error form_error" id="form-error-rx_product_id_2"></div>
                            <select name="rx_product_id_2" id="rx_product_id_2">
                                <option value="">Select Product</option>
                                <?php foreach ($products as $product){ ?>
                                <option value="<?php echo $product->id; ?>"><?php echo $product->product_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Validity</label>
                            <div class="error form_error" id="form-error-rx_validity_2"></div>
                            <input type="number" min="0" name="rx_validity_2" placeholder="Days">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Dosage</label>
                            <div class="error form_error" id="form-error-rx_dosage_2"></div>
                            <input type="number" min="0" name="rx_dosage_2" placeholder="Number">
                        </div>
                    </div>

                    <!----Product 3----->
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Product 3</label>
                            <div class="error form_error" id="form-error-rx_product_id_3"></div>
                            <select name="rx_product_id_3" id="rx_product_id_3">
                                <option value="">Select Product</option>
                                <?php foreach ($products as $product){ ?>
                                <option value="<?php echo $product->id; ?>"><?php echo $product->product_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Validity</label>
                            <div class="error form_error" id="form-error-rx_validity_3"></div>
                            <input type="number" min="0" name="rx_validity_3" placeholder="Days">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Dosage</label>
                            <div class="error form_error" id="form-error-rx_dosage_3"></div>
                            <input type="number" min="0" name="rx_dosage_3" placeholder="Number">
                        </div>
                    </div>

                    <!----Product 4----->
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Product 4</label>
                            <div class="error form_error" id="form-error-rx_product_id_4"></div>
                            <select name="rx_product_id_4" id="rx_product_id_4">
                                <option value="">Select Product</option>
                                <?php foreach ($products as $product){ ?>
                                <option value="<?php echo $product->id; ?>"><?php echo $product->product_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Validity</label>
                            <div class="error form_error" id="form-error-rx_validity_4"></div>
                            <input type="number" min="0" name="rx_validity_4" placeholder="Days">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Dosage</label>
                            <div class="error form_error" id="form-error-rx_dosage_4"></div>
                            <input type="number" min="0" name="rx_dosage_4" placeholder="Number">
                        </div>
                    </div>

                    <!----Product 5----->
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Product 5</label>
                            <div class="error form_error" id="form-error-rx_product_id_5"></div>
                            <select name="rx_product_id_5" id="rx_product_id_5">
                                <option value="">Select Product</option>
                                <?php foreach ($products as $product){ ?>
                                <option value="<?php echo $product->id; ?>"><?php echo $product->product_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Validity</label>
                            <div class="error form_error" id="form-error-rx_validity_5"></div>
                            <input type="number" min="0" name="rx_validity_5" placeholder="Days">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Dosage</label>
                            <div class="error form_error" id="form-error-rx_dosage_5"></div>
                            <input type="number" min="0" name="rx_dosage_5" placeholder="Number">
                        </div>
                    </div>

                    <!----Devices----->
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Device 1</label>
                            <div class="error form_error" id="form-error-rx_device_id_1"></div>
                            <select name="rx_device_id_1" id="rx_device_id_1">
                                <option value="">Select Device</option>
                                <?php foreach ($devices as $device_row){ ?>
                                <option value="<?php echo $device_row->id; ?>"><?php echo $device_row->device; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Device 2</label>
                            <div class="error form_error" id="form-error-rx_device_id_2"></div>
                            <select name="rx_device_id_2" id="rx_device_id_2">
                                <option value="">Select Device</option>
                                <?php foreach ($devices as $device_row){ ?>
                                <option value="<?php echo $device_row->id; ?>"><?php echo $device_row->device; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    

                    <div class="col-sm-12">
                        <div class="input_box">
                            <label>&nbsp;</label><br>
                            <input type="submit" name="submit" id="submit" value="Add" class="btn btn-primary">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>
            </div>
            </form>
            <!-- End inner_boxes -->

            <div class="details_table">
                <div class="col-lg-12">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-1">RX Date</th>
                                <th class="col-sm-2">RX File</th>
                                <th class="col-sm-4">Products</th>
                                <th class="col-sm-1">Device</th>
                                <th class="col-sm-1">HCP</th>
                                <th class="col-sm-1">Date</th>
                                <th class="action">ACTION</th>
                            </tr>
                            <?php
                            if(!empty($patient_rx)){
                               foreach ($patient_rx as $row){
                            ?>
                            <tr>
                                <td><?php echo e($row->rx_date); ?></td>
                                <td>
                                    <?php if(!empty($row->rx_file1)){ ?>
                                        <a href="uploads/rx/<?php echo e($row->rx_file1); ?>" target="_blank"><?php echo e($row->rx_file1); ?></a>
                                    <?php }else{ ?>
                                        No file
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php
                                    if(!empty($row->rx_product_1)){
                                        echo '<span class="rx_product_row"><strong>'.$row->rx_product_1.':</strong>&nbsp;&nbsp;
                                        Validity : '.$row->rx_validity_1.' Days <strong>/</strong>
                                        Dosage : '.$row->rx_dosage_1.'</span><br>';
                                    }
                                    if(!empty($row->rx_product_2)){
                                        echo '<span class="rx_product_row"><strong>'.$row->rx_product_2.':</strong>&nbsp;&nbsp;
                                        Validity : '.$row->rx_validity_2.' Days <strong>/</strong>
                                        Dosage : '.$row->rx_dosage_2.'</span><br>';
                                    }
                                    if(!empty($row->rx_product_3)){
                                        echo '<span class="rx_product_row"><strong>'.$row->rx_product_3.':</strong>&nbsp;&nbsp;
                                        Validity : '.$row->rx_validity_3.' Days <strong>/</strong>
                                        Dosage : '.$row->rx_dosage_3.'</span><br>';
                                    }
                                    if(!empty($row->rx_product_4)){
                                        echo '<span class="rx_product_row"><strong>'.$row->rx_product_4.':</strong>&nbsp;&nbsp;
                                        Validity : '.$row->rx_validity_4.' Days <strong>/</strong>
                                        Dosage : '.$row->rx_dosage_4.'</span><br>';
                                    }
                                    if(!empty($row->rx_product_5)){
                                        echo '<span class="rx_product_row"><strong>'.$row->rx_product_5.':</strong>&nbsp;&nbsp;
                                        Validity : '.$row->rx_validity_5.' Days <strong>/</strong>
                                        Dosage : '.$row->rx_dosage_5.'</span><br>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    if(!empty($row->rx_device_1)){
                                        echo '<span class="rx_product_row"><strong>'.$row->rx_device_1.'</strong></span><br>';
                                    }
                                    if(!empty($row->rx_device_2)){
                                        echo '<span class="rx_product_row"><strong>'.$row->rx_device_2.'</strong></span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if($row->yoga_session == 'yes'){ echo 'Yoga Session <br>'; } ?>
                                    <?php if($row->dietician == 'yes'){ echo 'Dietician <br>'; } ?>
                                    <?php if($row->pulmonary_physiotherapist == 'yes'){ echo 'Pulmonary Physiotherapist <br>'; } ?>
                                    <?php if($row->spirometry == 'yes'){ echo 'Spirometry'; } ?>
                                    <?php if($row->psychologist == 'yes'){ echo 'Psychologist'; } ?>
                                </td>
                                <td>
                                    Created at<br>
                                    <?php echo e(date('d-M-Y', strtotime($row->created_at))); ?><br><br>
                                    Updated at<br>
                                    <?php echo e(date('d-M-Y', strtotime($row->updated_at))); ?><br><br>
                                </td>
                                <td class="action">
                                    <a class="rx_edit_btn" data-id="<?php echo e($row->id); ?>"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                    <span class="checkbox">
                                        <input name="rxDataID_checkbox" class="styled" type="checkbox" value="<?php echo e($row->id); ?>">
                                        <label for="checkbox1"></label>
                                    </span>
                                </td>
                            </tr>
                            <tr class="row_form_edit" id="row_rx_edit_<?php echo e($row->id); ?>">
                                <td colspan="9">
                                    <div class="inner_boxes">  
                                        <form class="prescriptionEdit_form" action="" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="patientID" value="<?php echo e($result->id); ?>">    
                                        <input type="hidden" name="rxDataID" value="<?php echo e($row->id); ?>">   
                                        <div class="input_boxes"> 
                                            <div class="col-sm-2">
                                                <div class="input_box">
                                                    <label>RX Date</label>
                                                    <div class="error form_error" id="form-error-edit-rx_date"></div>
                                                    <input type="text" name="rx_date" placeholder="RX Date" class="datepicker" value="<?php echo e($row->rx_date); ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="input_box">
                                                    <label>Document</label>
                                                    <div class="error form_error" id="form-error-edit-rx_file1"></div>
                                                    <?php
                                                    if(strlen($row->rx_file1)>15 && file_exists('uploads/rx/'.$row->rx_file1)){
                                                        echo '<div class="file_exist_cont" id="rx_exist_cont_'.$row->id.'">';
                                                            echo '<input type="hidden" name="rx_file1_exist" id="rx_file1_exist" value="'.$row->rx_file1.'">';
                                                            echo '<img src="admin/assets/images/docs.png" width="30">';
                                                            echo '<span class="delete_icon delete_rx_file" data-id="'.$row->id.'" data-file="'.$row->rx_file1.'" data-field="rx_file1"><i class="fa fa-minus-circle" aria-hidden="true"></i></span>';
                                                        echo '</div>';

                                                    }else{
                                                        echo '<input type="file" name="rx_file1">';
                                                    }

                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="input_box">
                                                    <label>HCP Recommended</label>
                                                    <div class="error form_error" id="form-error-edit-hcp"></div>
                                                    <div class="checkbox">
                                                        <input type="checkbox" name="yoga_session" id="yoga_session_<?php echo e($row->id); ?>" value="yes" <?php if($row->yoga_session=='yes'){ echo 'checked'; } ?>>
                                                        <label for="yoga_session_<?php echo e($row->id); ?>">Yoga Session</label>

                                                        <input type="checkbox" name="dietician" id="dietician_<?php echo e($row->id); ?>" value="yes" <?php if($row->dietician=='yes'){ echo 'checked'; } ?>>
                                                        <label for="dietician_<?php echo e($row->id); ?>">Dietician</label>

                                                        <input type="checkbox" name="pulmonary_physiotherapist" id="pulmonary_physiotherapist_<?php echo e($row->id); ?>" value="yes" <?php if($row->pulmonary_physiotherapist=='yes'){ echo 'checked'; } ?>>
                                                        <label for="pulmonary_physiotherapist_<?php echo e($row->id); ?>">Pulmonary Physiotherapist</label>

                                                        <input type="checkbox" name="spirometry" id="spirometry_<?php echo e($row->id); ?>" value="yes" <?php if($row->spirometry=='yes'){ echo 'checked'; } ?>>
                                                        <label for="spirometry_<?php echo e($row->id); ?>">Spirometry</label>

                                                        <input type="checkbox" name="psychologist" id="psychologist_<?php echo e($row->id); ?>" value="yes" <?php if($row->psychologist=='yes'){ echo 'checked'; } ?>>
                                                        <label for="psychologist_<?php echo e($row->id); ?>">Psychologist</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <!----Product 1----->
                                            <div class="col-sm-4">
                                                <div class="input_box">
                                                    <label>Product 1</label>
                                                    <div class="error form_error" id="form-error-edit-rx_product_id_1"></div>
                                                    <select name="rx_product_id_1" id="rx_product_id_1">
                                                        <option value="">Select Product</option>
                                                        <?php foreach ($products as $product){ ?>
                                                        <option value="<?php echo $product->id; ?>" <?php if($row->rx_product_id_1==$product->id){ echo 'selected'; } ?>><?php echo $product->product_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Validity</label>
                                                    <div class="error form_error" id="form-error-edit-rx_validity_1"></div>
                                                    <input type="number" min="0" name="rx_validity_1" placeholder="Days" value="<?php echo e($row->rx_validity_1); ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Dosage</label>
                                                    <div class="error form_error" id="form-error-edit-rx_dosage_1"></div>
                                                    <input type="number" min="0" name="rx_dosage_1" placeholder="Number" value="<?php echo e($row->rx_dosage_1); ?>">
                                                </div>
                                            </div>

                                            <!----Product 2----->
                                            <div class="col-sm-4">
                                                <div class="input_box">
                                                    <label>Product 2</label>
                                                    <div class="error form_error" id="form-error-edit-rx_product_id_2"></div>
                                                    <select name="rx_product_id_2" id="rx_product_id_2">
                                                        <option value="">Select Product</option>
                                                        <?php foreach ($products as $product){ ?>
                                                        <option value="<?php echo $product->id; ?>" <?php if($row->rx_product_id_2==$product->id){ echo 'selected'; } ?>><?php echo $product->product_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Validity</label>
                                                    <div class="error form_error" id="form-error-edit-rx_validity_2"></div>
                                                    <input type="number" min="0" name="rx_validity_2" placeholder="Days" value="<?php echo e($row->rx_validity_2); ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Dosage</label>
                                                    <div class="error form_error" id="form-error-edit-rx_dosage_2"></div>
                                                    <input type="number" min="0" name="rx_dosage_2" placeholder="Number" value="<?php echo e($row->rx_dosage_2); ?>">
                                                </div>
                                            </div>

                                            <!----Product 3----->
                                            <div class="col-sm-4">
                                                <div class="input_box">
                                                    <label>Product 3</label>
                                                    <div class="error form_error" id="form-error-edit-rx_product_id_3"></div>
                                                    <select name="rx_product_id_3" id="rx_product_id_3">
                                                        <option value="">Select Product</option>
                                                        <?php foreach ($products as $product){ ?>
                                                        <option value="<?php echo $product->id; ?>" <?php if($row->rx_product_id_3==$product->id){ echo 'selected'; } ?>><?php echo $product->product_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Validity</label>
                                                    <div class="error form_error" id="form-error-edit-rx_validity_3"></div>
                                                    <input type="number" min="0" name="rx_validity_3" placeholder="Days" value="<?php echo e($row->rx_validity_3); ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Dosage</label>
                                                    <div class="error form_error" id="form-error-edit-rx_dosage_3"></div>
                                                    <input type="number" min="0" name="rx_dosage_3" placeholder="Number" value="<?php echo e($row->rx_dosage_3); ?>">
                                                </div>
                                            </div>

                                            <!----Product 4----->
                                            <div class="col-sm-4">
                                                <div class="input_box">
                                                    <label>Product 4</label>
                                                    <div class="error form_error" id="form-error-edit-rx_product_id_4"></div>
                                                    <select name="rx_product_id_4" id="rx_product_id_4">
                                                        <option value="">Select Product</option>
                                                        <?php foreach ($products as $product){ ?>
                                                        <option value="<?php echo $product->id; ?>" <?php if($row->rx_product_id_4==$product->id){ echo 'selected'; } ?>><?php echo $product->product_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Validity</label>
                                                    <div class="error form_error" id="form-error-edit-rx_validity_4"></div>
                                                    <input type="number" min="0" name="rx_validity_4" placeholder="Days" value="<?php echo e($row->rx_validity_4); ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Dosage</label>
                                                    <div class="error form_error" id="form-error-edit-rx_dosage_4"></div>
                                                    <input type="number" min="0" name="rx_dosage_4" placeholder="Number" value="<?php echo e($row->rx_dosage_4); ?>">
                                                </div>
                                            </div>

                                            <!----Product 5----->
                                            <div class="col-sm-4">
                                                <div class="input_box">
                                                    <label>Product 5</label>
                                                    <div class="error form_error" id="form-error-edit-rx_product_id_5"></div>
                                                    <select name="rx_product_id_5" id="rx_product_id_5">
                                                        <option value="">Select Product</option>
                                                        <?php foreach ($products as $product){ ?>
                                                        <option value="<?php echo $product->id; ?>" <?php if($row->rx_product_id_5==$product->id){ echo 'selected'; } ?>><?php echo $product->product_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Validity</label>
                                                    <div class="error form_error" id="form-error-edit-rx_validity_5"></div>
                                                    <input type="number" min="0" name="rx_validity_5" placeholder="Days" value="<?php echo e($row->rx_validity_5); ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>Dosage</label>
                                                    <div class="error form_error" id="form-error-edit-rx_dosage_5"></div>
                                                    <input type="number" min="0" name="rx_dosage_5" placeholder="Number" value="<?php echo e($row->rx_dosage_5); ?>">
                                                </div>
                                            </div>

                                            <!----Devices----->
                                            <div class="col-sm-4">
                                                <div class="input_box">
                                                    <label>Device 1</label>
                                                    <div class="error form_error" id="form-error-edit-rx_device_id_1"></div>
                                                    <select name="rx_device_id_1" id="rx_device_id_1">
                                                        <option value="">Select Device</option>
                                                        <?php foreach ($devices as $device_row){ ?>
                                                        <option value="<?php echo $device_row->id; ?>" <?php if($row->rx_device_id_1==$device_row->id){ echo 'selected'; } ?>><?php echo $device_row->device; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="input_box">
                                                    <label>Device 2</label>
                                                    <div class="error form_error" id="form-error-edit-rx_device_id_2"></div>
                                                    <select name="rx_device_id_2" id="rx_device_id_2">
                                                        <option value="">Select Device</option>
                                                        <?php foreach ($devices as $device_row){ ?>
                                                        <option value="<?php echo $device_row->id; ?>" <?php if($row->rx_device_id_2==$device_row->id){ echo 'selected'; } ?>><?php echo $device_row->device; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="input_box">
                                                    <label>&nbsp;</label>
                                                    <div class="error form_error"></div>
                                                    <input type="submit" name="submit" id="submit" value="Update" class="btn btn-primary">
                                                </div>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php
                               }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="clr"></div>
            </div>

        </div>

    </div>
    <!-- /.row -->

<script type="text/javascript">
$(document).ready(function() {

    $("#add_rx_btn").on('click',(function(){   
        $("#add_rx_form").toggleClass("active");        
    }));


    $("#prescription_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/store_rx",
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



    $(".prescriptionEdit_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/store_rx",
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
                        $("#form-error-edit-"+i).html(val);
                        $("#form-error-edit-"+i).addClass('alert alert-danger');
                    });
                }
            }
        });

    }));

    $(".delete_rx_file").on('click',(function(){
        var data_id = $(this).data('id');
        var data_file = $(this).data('file');
        var data_field = $(this).data('field');

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/deleteRxFile",
            data: {"_token":"<?php echo e(csrf_token()); ?>",data_id:data_id,data_file:data_file,data_field:data_field},
            dataType: 'json',
            success: function(result) {
                $("#rx_exist_cont_"+data_id).html('<input type="file" name="rx_file1">');
              //location.reload(true);
            },
            error: function(data){
                var responseData = data.responseJSON;     
                jQuery.each( responseData.error.errors, function( i, val ) {
                    $("#form-error-"+i).html(val);
                }); 
            }
        });

    }));

    $(".rx_edit_btn").on('click',(function(){
        var data_id = $(this).data('id');
        $('#row_rx_edit_'+data_id).css({'display':'table-row'})
    }));


    $("#delete_rx_records").on('click',(function(e){
        e.preventDefault();

        var dataID = [];
        $.each($("input[name='rxDataID_checkbox']:checked"), function(){            
            dataID.push($(this).val());
        });

        if(dataID.length == 0){
            alert('No records are selected');
        }else{
            if (confirm('Are you sure you want to delete these records?')) {
                $.ajax({
                    type: "POST",
                    url: '<?php echo URL::to('/'); ?>/gdppa/patients/deleteRx',
                    data: {"_token":"<?php echo e(csrf_token()); ?>", "dataID":dataID},
                    dataType: 'json',
                    success: function(response) {
                        window.location.reload(true);
                    }
                });
            }
        }

      }));

});
</script><?php /**PATH C:\laragon\www\jairespi\resources\views/admin/patients/rx_crud.blade.php ENDPATH**/ ?>