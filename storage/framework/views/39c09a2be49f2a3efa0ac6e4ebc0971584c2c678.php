<div class="export_box" id="export_box">
        <div class="row">
            <div class="my_panel">
                <div class="inner_box ">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title">
                                Export Data
                            </div>
                        </div>
                    </div>
                    <div class="export_form">
                        <form id="export_form" action="gdppa/physio/export" method="POST">
                        <input type="hidden" name="appointment_type" value="pulmonary_physiotherapist">
                        <?php echo csrf_field(); ?>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-export_startDate"></div>
                                <input type="text" name="export_startDate" placeholder="Start Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-export_endDate"></div>
                                <input type="text" name="export_endDate" placeholder="End Date" class="datepicker">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-export_status"></div>
                                <select name="export_status">
                                    <option value="">Select Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input_box">
                                <button type="submit" id="export_btn" class="btn btn-info">Export</button>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="clr"></div>
                </div>
                <!-- export_box end -->
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- patients_filter end --><?php /**PATH /var/www/jairespi/resources/views/admin/physio/export.blade.php ENDPATH**/ ?>