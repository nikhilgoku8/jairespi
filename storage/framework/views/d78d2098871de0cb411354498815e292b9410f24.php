<div class="row" id="prescription">

        <div class="my_panel form_box">

            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">Appointments</div>
                </div>
                <div class="right_section">
                    <div class="purple_hollow_btn">
                        <a href="<?php echo e(url('gdppa/appointments/book/'.$result->id)); ?>" target="_blank">Book New</a>
                    </div>
                </div>
            </div>
                
            <!-- Start inner_boxes -->
            <form id="recording_form" action="" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="patientID" value="<?php echo e($result->id); ?>">    

            <div class="inner_boxes" id="add_recording_form">    

                <div class="input_boxes">
                    <div class="col-sm-2">
                        <div class="input_box">
                            <label>Call Date</label>
                            <div class="error form_error" id="form-error-call_date"></div>
                            <input type="text" name="call_date" placeholder="Call Date" class="datepicker">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Recording File</label>
                            <div class="error form_error" id="form-error-recording_file1"></div>
                            <input type="file" name="recording_file1">
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="input_box center">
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
                                <th class="col-sm-3">Appointment Type</th>
                                <th class="col-sm-3 center">Date & Time</th>
                                <th class="col-sm-3 center">Status</th>
                                <th class="action">ACTION</th>
                            </tr>
                            <?php
                            if(!empty($appointments)){
                               foreach ($appointments as $row){
                            ?>
                            <tr>
                                <td><?php echo e($row->appointment_type); ?></td>
                                <td class="center"><?php echo e($row->appointment_date); ?> / <?php echo e($row->appointment_time); ?></td>
                                <td class="center"><?php if($row->status=='completed'){ echo '<span class="active">COMPLETED</span>'; }else if($row->status=='pending'){ echo '<span class="inactive">PENDING</span>'; }else{ echo '<span class="pending">UPCOMING</span>'; } ?></td>
                                <td class="center">
                                    <?php if($row->status!='completed'): ?>
                                        <a href="<?php echo e(url('gdppa/appointments/edit/'.$row->id)); ?>" class="edit_details">Reschedule</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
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
<?php /**PATH C:\laragon\www\jairespi\resources\views/admin/patients/appointments.blade.php ENDPATH**/ ?>