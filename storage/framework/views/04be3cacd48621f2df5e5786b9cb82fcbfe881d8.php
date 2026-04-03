<?php $__env->startSection('content'); ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Patients</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/patients')); ?>">Patients</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <a href="gdppa/patients">Back</a>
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
                            <div class="title">Add New Patient</div>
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
                                <label>Preferred Language</label>
                                <div class="error form_error" id="form-error-preferred_language"></div>
                                <select name="preferred_language" id="preferred_language">
                                    <option value="">Select Language</option>
                                    <option value="Assamese">Assamese</option>
                                    <option value="Bengali">Bengali</option>
                                    <option value="English">English</option>
                                    <option value="Gujarati">Gujarati</option>
                                    <option value="Hindi">Hindi</option>
                                    <option value="Kannada">Kannada</option>
                                    <option value="Malayalam">Malayalam</option>
                                    <option value="Marathi">Marathi</option>
                                    <option value="Oriya">Oriya</option>
                                    <option value="Punjabi">Punjabi</option>
                                    <option value="Tamil">Tamil</option>
                                    <option value="Telugu">Telugu</option>
                                    <option value="Urdu">Urdu</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="inner_boxes">
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>First Name</label>
                                <div class="error form_error" id="form-error-fname"></div>
                                <input type="text" name="fname" placeholder="First Name">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Middle Name</label>
                                <div class="error form_error" id="form-error-mname"></div>
                                <input type="text" name="mname" placeholder="Middle Name">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Last Name</label>
                                <div class="error form_error" id="form-error-lname"></div>
                                <input type="text" name="lname" placeholder="Last Name">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Guardian Name</label>
                                <div class="error form_error" id="form-error-guardian_name"></div>
                                <input type="text" name="guardian_name" placeholder="Guardian Name">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>DOB</label>
                                <div class="error form_error" id="form-error-dob"></div>
                                <input type="text" name="dob" id="dob" placeholder="DOB" class="datepicker" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Age</label>
                                <div class="error form_error" id="form-error-age"></div>
                                <input type="number" min="0" name="age" id="age" placeholder="Age">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Gender</label>
                                <div class="error form_error" id="form-error-gender"></div>
                                <select name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Mobile</label>
                                <div class="error form_error" id="form-error-mobile_no"></div>
                                <input type="text" name="mobile_no" placeholder="Mobile">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Alt Mobile</label>
                                <div class="error form_error" id="form-error-mobile_alt_no"></div>
                                <input type="text" name="mobile_alt_no" placeholder="Alt Mobile">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Email</label>
                                <div class="error form_error" id="form-error-email"></div>
                                <input type="text" name="email" placeholder="Email">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>


                    <div class="box_title style2">Address</div>
                    <div class="input_boxes">
                        <div class="col-sm-12">
                            <div class="input_box">
                                <label>Communication Address</label>
                                <div class="error form_error" id="form-error-comm_address"></div>
                                <input type="text" name="comm_address" id="comm_address" placeholder="Communication Address">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Communication State</label>
                                <div class="error form_error" id="form-error-comm_state_id"></div>
                                <select name="comm_state_id" id="comm_state_id">
                                    <option value="">Select State</option>
                                    <?php foreach ($states as $row){ ?>
                                    <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Communication City</label>
                                <div class="error form_error" id="form-error-comm_city_id"></div>
                                <select name="comm_city_id" id="comm_city_id">
                                    <option value="">Select City</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Communication Pincode</label>
                                <div class="error form_error" id="form-error-comm_pincode"></div>
                                <input type="text" name="comm_pincode" id="comm_pincode" placeholder="Communication Pincode">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-12">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-same_address"></div>
                                <div class="checkbox">
                                    <input type="checkbox" name="same_address" id="same_address" placeholder="Same Address" value="yes">
                                    <label for="same_address">Delivery address same as Communication address</label>
                                </div>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-12">
                            <div class="input_box">
                                <label>Delivery Address</label>
                                <div class="error form_error" id="form-error-delivery_address"></div>
                                <input type="text" name="delivery_address" id="delivery_address" placeholder="Delivery Address" class="delivery_fields">
                            </div>
                        </div>
                        <input type="hidden" id="delivery_country_id">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Delivery State</label>
                                <div class="error form_error" id="form-error-delivery_state_id"></div>
                                <select name="delivery_state_id" id="delivery_state_id" class="delivery_fields">
                                    <option value="">Select State</option>
                                    <?php foreach ($states as $row){ ?>
                                    <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Delivery City</label>
                                <div class="error form_error" id="form-error-delivery_city_id"></div>
                                <select name="delivery_city_id" id="delivery_city_id" class="delivery_fields">
                                    <option value="">Select City</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Delivery Pincode</label>
                                <div class="error form_error" id="form-error-delivery_pincode"></div>
                                <input type="text" name="delivery_pincode" id="delivery_pincode" placeholder="Delivery Pincode" class="delivery_fields">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="box_title style2">Doctor</div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Doctor</label>
                                <div class="error form_error" id="form-error-doctor_id"></div>
                                <input type="hidden" name="doctor_zone" id="doctor_zone">
                                <select name="doctor_id" id="doctor_id">
                                    <option value="">Select Doctor</option>
                                    <?php foreach ($doctors as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" data-zone="<?php echo $row->zone; ?>"><?php echo $row->fname.', '.$row->clinic_name.', '.$row->city; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Indication</label>
                                <div class="error form_error" id="form-error-indication"></div>
                                <select name="indication" id="indication">
                                    <option value="">Select</option>
                                    <option value="Asthma">Asthma</option>
                                    <option value="Bronchiectasis">Bronchiectasis</option>
                                    <option value="COPD">COPD</option>
                                    <option value="NA">NA</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="box_title style2">Device Demo</div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Device Demo Date</label>
                                <div class="error form_error" id="form-error-device_demo_date"></div>
                                <input type="text" name="device_demo_date" id="device_demo_date" class="appointment_datepicker" placeholder="Device Demo Date" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Device Demo Time</label>
                                <div class="error form_error" id="form-error-device_demo_time"></div>
                                <select name="device_demo_time" id="device_demo_time">
                                    <option value="">Select Time Slot</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>


                    <div class="box_title style2">Services Offered</div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-service_device_education"></div>
                                <div class="checkbox">
                                    <input type="checkbox" name="service_device_education" id="service_device_education" value="yes" class="services_offered_checkbox" data-option="service_device_education" checked readonly="true">
                                    <label for="service_device_education">Device Education</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-service_device_education_freq"></div>
                                <select name="service_device_education_freq" id="service_device_education_freq">
                                    <option value="">Select Frequency</option>
                                    <option value="0">0 Days</option>
                                    <option value="30">30 Days</option>
                                    <option value="60">60 Days</option>
                                    <option value="180">180 Days</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>


                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-service_disease_awareness"></div>
                                <div class="checkbox">
                                    <input type="checkbox" name="service_disease_awareness" id="service_disease_awareness" value="yes" class="services_offered_checkbox" data-option="service_disease_awareness">
                                    <label for="service_disease_awareness">Disease Awareness</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-service_disease_awareness_freq"></div>
                                <select name="service_disease_awareness_freq" id="service_disease_awareness_freq" disabled>
                                    <option value="">Select Frequency</option>
                                    <option value="0">0 Days</option>
                                    <option value="30">30 Days</option>
                                    <option value="60">60 Days</option>
                                    <option value="180">180 Days</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>


                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-service_lifestyle_management"></div>
                                <div class="checkbox">
                                    <input type="checkbox" name="service_lifestyle_management" id="service_lifestyle_management" value="yes" class="services_offered_checkbox" data-option="service_lifestyle_management">
                                    <label for="service_lifestyle_management">Lifestyle Management</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-service_lifestyle_management_freq"></div>
                                <select name="service_lifestyle_management_freq" id="service_lifestyle_management_freq" disabled>
                                    <option value="">Select Frequency</option>
                                    <option value="0">0 Days</option>
                                    <option value="30">30 Days</option>
                                    <option value="60">60 Days</option>
                                    <option value="180">180 Days</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-service_medical_adherence"></div>
                                <div class="checkbox">
                                    <input type="checkbox" name="service_medical_adherence" id="service_medical_adherence" value="yes" class="services_offered_checkbox" data-option="service_medical_adherence" checked readonly="true">
                                    <label for="service_medical_adherence">Medical Adherence</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-service_medical_adherence_freq"></div>
                                <select name="service_medical_adherence_freq" id="service_medical_adherence_freq">
                                    <option value="">Select Frequency</option>
                                    <option value="0">0 Days</option>
                                    <option value="30">30 Days</option>
                                    <option value="60">60 Days</option>
                                    <option value="180">180 Days</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>


                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <input type="submit" name="submit" id="submit" value="Save" class="btn btn-primary">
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

    $("#dob").on('change',(function(e){
        var dob = $(this).val();
        dob = new Date(dob);
        var today = new Date();
        var age = Math.floor((today-dob) / (365.25 * 24 * 60 * 60 * 1000));
        $('#age').val(age);
    }));

    $("#doctor_id").on('change',(function(e){
        var doctor_zone = $("select[name=doctor_id]").find(':selected').data('zone');
        $('#doctor_zone').val(doctor_zone);
    }));

    $("#device_demo_date").on('change',(function(e){
        var device_demo_date = $(this).val();

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/appointments/getData_timeSlots",
            data: {"_token":"<?php echo e(csrf_token()); ?>", "appointment_date":device_demo_date, "appointment_type":"device_demo"},
            dataType: 'json',
            success: function(result) {
                $("#device_demo_time option").remove();
                $("#device_demo_time").append('<option value="">Select Time Slot</option>');
                jQuery.each( result, function( i, val ) {                    
                    $("#device_demo_time").append('<option value="'+val['time_slot']+'">'+val['title']+'</option>');
                });
            },
            error: function(data){
                
            }
        });

    }));

    $("#data_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/patients/";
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


    $("#comm_state_id").on('change', function(){
        
        var state_id = $(this).val();        

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/dashboard/getData_cities",
            data: {"_token":"<?php echo e(csrf_token()); ?>", "state_id":state_id},
            dataType: 'json',
            success: function(result) {
                $("#comm_city_id option").remove();
                $("#comm_city_id").append('<option value="">Select City</option>');
                jQuery.each( result, function( i, val ) {                    
                    $("#comm_city_id").append('<option value="'+val['id']+'">'+val['name']+'</option>');
                });
            },
            error: function(data){
                
            }
        });

    });


    $("#delivery_country_id").on('change', function(){
        
        var country_id = '101';        

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/dashboard/getData_states",
            data: {"_token":"<?php echo e(csrf_token()); ?>", "country_id":country_id},
            dataType: 'json',
            success: function(result) {
                $("#delivery_state_id option").remove();
                $("#delivery_state_id").append('<option value="">Select State</option>');
                jQuery.each( result, function( i, val ) {                    
                    $("#delivery_state_id").append('<option value="'+val['id']+'">'+val['name']+'</option>');
                });
            },
            error: function(data){
                
            }
        });

    });


    $("#delivery_state_id").on('change', function(){
        
        var state_id = $(this).val();        

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/dashboard/getData_cities",
            data: {"_token":"<?php echo e(csrf_token()); ?>", "state_id":state_id},
            dataType: 'json',
            success: function(result) {
                $("#delivery_city_id option").remove();
                $("#delivery_city_id").append('<option value="">Select City</option>');
                jQuery.each( result, function( i, val ) {                    
                    $("#delivery_city_id").append('<option value="'+val['id']+'">'+val['name']+'</option>');
                });
            },
            error: function(data){
                
            }
        });

    });


    $("#same_address").on('click', function(){
        
        if ($(this).is(':checked')) {
            $(".delivery_fields").prop('disabled', true);

            var comm_state_id = $("#comm_state_id").val();
            var comm_state_text = $("#comm_state_id option:selected").text();

            var comm_city_id = $("#comm_city_id").val();
            var comm_city_text = $("#comm_city_id option:selected").text();

            $("#delivery_address").val( $("#comm_address").val() );
            //$("#delivery_state_id").val( $("#comm_state_id").val() ).change();
            $("#delivery_state_id").html('<option value="'+comm_state_id+'">'+comm_state_text+'</option>');
            $("#delivery_city_id").html('<option value="'+comm_city_id+'">'+comm_city_text+'</option>');
            
            $("#delivery_pincode").val( $("#comm_pincode").val() );

        }else{
            $(".delivery_fields").prop('disabled', false);

            $("#delivery_country_id").trigger("change");
            $("#delivery_city_id").html('<option value="">Select City</option>');
        }

    });

});
</script>
            
<?php $__env->stopSection(); ?>    
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/patients/create.blade.php ENDPATH**/ ?>