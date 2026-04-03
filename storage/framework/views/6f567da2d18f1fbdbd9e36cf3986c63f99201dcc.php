<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">View Patient - <?php echo e($result->uid); ?></h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/patients')); ?>">Patients</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <?php if($result->for_approval=='sent' && $result->approval_status=='no'){ ?>
                        <?php if(in_array(Session::get('userType'), array('superadmin','manager'))){ ?>
                            
                            <div class="orange_filled_btn"><button type="button" id="patientApprBtn" data-id="<?php echo e($result->id); ?>" data-uid="<?php echo e($result->uid); ?>" data-patient_name="<?php echo e($result->fname); ?> <?php echo e($result->mname); ?> <?php echo e($result->lname); ?>" data-uid="<?php echo e($result->uid); ?>" data-taskcount="<?php echo e($task_count); ?>" data-enrolment_date="<?php echo e($result->enrolment_date); ?>">Approve</button><br><span><?php echo e(date('d-M-Y H:i:s', strtotime($result->for_approval_date))); ?></span></div>

                            <div class="orange_hollow_btn">
                                <a id="filter_option" class="reject_option">Reject</a>
                            </div>

                        <?php } ?>
                    <?php }else if($result->for_approval=='sent' && $result->approval_status=='yes'){ ?>
                        <div class="green_filled_btn"><a class="disabled">Approved</a><br><span><?php echo e(date('d-M-Y H:i:s', strtotime($result->approval_status_date))); ?></span></div>
                    <?php } ?>
                    
                    <div class="blue_filled_btn"><a href="gdppa/patients">Back</a></div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <?php echo $__env->make('admin.patients.reject_patient', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
            <input type="hidden" name="dataID" value="<?php echo e($result->id); ?>">
            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="title_text">
                        <div class="title">View Patient</div>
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

                <div class="inner_boxes">
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Preferred Language</label>
                                <div class="error form_error" id="form-error-preferred_language"></div>
                                <select name="preferred_language" id="preferred_language">
                                    <option value="">Select Language</option>
                                    <option value="Assamese" <?php if($result->preferred_language=='Assamese'){ echo 'selected'; } ?>>Assamese</option>
                                    <option value="Bengali" <?php if($result->preferred_language=='Bengali'){ echo 'selected'; } ?>>Bengali</option>
                                    <option value="English" <?php if($result->preferred_language=='English'){ echo 'selected'; } ?>>English</option>
                                    <option value="Gujarati" <?php if($result->preferred_language=='Gujarati'){ echo 'selected'; } ?>>Gujarati</option>
                                    <option value="Hindi" <?php if($result->preferred_language=='Hindi'){ echo 'selected'; } ?>>Hindi</option>
                                    <option value="Kannada" <?php if($result->preferred_language=='Kannada'){ echo 'selected'; } ?>>Kannada</option>
                                    <option value="Malayalam" <?php if($result->preferred_language=='Malayalam'){ echo 'selected'; } ?>>Malayalam</option>
                                    <option value="Marathi" <?php if($result->preferred_language=='Marathi'){ echo 'selected'; } ?>>Marathi</option>
                                    <option value="Oriya" <?php if($result->preferred_language=='Oriya'){ echo 'selected'; } ?>>Oriya</option>
                                    <option value="Punjabi" <?php if($result->preferred_language=='Punjabi'){ echo 'selected'; } ?>>Punjabi</option>
                                    <option value="Tamil" <?php if($result->preferred_language=='Tamil'){ echo 'selected'; } ?>>Tamil</option>
                                    <option value="Telugu" <?php if($result->preferred_language=='Telugu'){ echo 'selected'; } ?>>Telugu</option>
                                    <option value="Urdu" <?php if($result->preferred_language=='Urdu'){ echo 'selected'; } ?>>Urdu</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>First Name</label>
                            <div class="error form_error" id="form-error-fname"></div>
                            <input type="text" name="fname" placeholder="First Name" value="<?php echo e($result->fname); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Middle Name</label>
                            <div class="error form_error" id="form-error-mname"></div>
                            <input type="text" name="mname" placeholder="Middle Name" value="<?php echo e($result->mname); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Last Name</label>
                            <div class="error form_error" id="form-error-lname"></div>
                            <input type="text" name="lname" placeholder="Last Name" value="<?php echo e($result->lname); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Guardian Name</label>
                            <div class="error form_error" id="form-error-guardian_name"></div>
                            <input type="text" name="guardian_name" placeholder="Guardian Name" value="<?php echo e($result->guardian_name); ?>">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>
                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>DOB</label>
                            <div class="error form_error" id="form-error-dob"></div>
                            <input type="text" name="dob" placeholder="DOB" class="datepicker" value="<?php echo e($result->dob); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Age</label>
                            <div class="error form_error" id="form-error-age"></div>
                            <input type="text" name="age" placeholder="Age" value="<?php echo e($result->age); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Gender</label>
                            <div class="error form_error" id="form-error-gender"></div>
                            <select name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male" <?php if($result->gender=='Male'){ echo 'selected'; } ?>>Male</option>
                                <option value="Female" <?php if($result->gender=='Female'){ echo 'selected'; } ?>>Female</option>
                                <option value="Other" <?php if($result->gender=='Other'){ echo 'selected'; } ?>>Other</option>
                            </select>
                        </div>                    </div>
                    <div class="clr"></div>
                </div>
                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Mobile</label>
                            <div class="error form_error" id="form-error-mobile_no"></div>
                            <input type="hidden" name="existing_mobile_no" value="<?php echo e($result->mobile_no); ?>">
                            <input type="text" name="mobile_no" placeholder="Mobile" value="<?php echo e($result->mobile_no); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Alt Mobile</label>
                            <div class="error form_error" id="form-error-mobile_alt_no"></div>
                            <input type="text" name="mobile_alt_no" placeholder="Alt Mobile" value="<?php echo e($result->mobile_alt_no); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Email</label>
                            <div class="error form_error" id="form-error-email"></div>
                            <input type="text" name="email" placeholder="Email" value="<?php echo e($result->email); ?>">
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
                            <input type="text" name="comm_address" placeholder="Communication Address" value="<?php echo e($result->comm_address); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Communication State</label>
                            <div class="error form_error" id="form-error-comm_state_id"></div>
                            <select name="comm_state_id" id="comm_state_id">
                                <option value="">Select State</option>
                                <?php foreach ($states as $row){ ?>
                                <option value="<?php echo $row->id; ?>" <?php if($result->comm_state_id==$row->id){ echo 'selected'; } ?>><?php echo $row->name; ?></option>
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
                                <?php foreach ($comm_cities as $row){ ?>
                                <option value="<?php echo $row->id; ?>" <?php if($result->comm_city_id==$row->id){ echo 'selected'; } ?>><?php echo $row->name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Communication Pincode</label>
                            <div class="error form_error" id="form-error-comm_pincode"></div>
                            <input type="text" name="comm_pincode" placeholder="Communication Pincode" value="<?php echo e($result->comm_pincode); ?>">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-12">
                        <div class="input_box">
                            <div class="error form_error" id="form-error-same_address"></div>
                            <div class="checkbox">
                                <input type="checkbox" name="same_address" id="same_address" placeholder="Same Address" value="yes" <?php if($result->same_address=='yes'){ echo 'checked'; } ?>>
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
                            <input type="text" name="delivery_address" placeholder="Delivery Address" class="delivery_fields" value="<?php echo e($result->delivery_address); ?>" <?php if($result->same_address=='yes'){ echo 'disabled'; } ?>>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Delivery State</label>
                            <div class="error form_error" id="form-error-delivery_state_id"></div>
                            <select name="delivery_state_id" id="delivery_state_id" class="delivery_fields" <?php if($result->same_address=='yes'){ echo 'disabled'; } ?>>
                                <option value="">Select State</option>
                                <?php foreach ($states as $row){ ?>
                                <option value="<?php echo $row->id; ?>" <?php if($result->delivery_state_id==$row->id){ echo 'selected'; } ?>><?php echo $row->name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Delivery City</label>
                            <div class="error form_error" id="form-error-delivery_city_id"></div>
                            <select name="delivery_city_id" id="delivery_city_id" class="delivery_fields" <?php if($result->same_address=='yes'){ echo 'disabled'; } ?>>
                                <option value="">Select City</option>
                                <?php foreach ($delivery_cities as $row){ ?>
                                <option value="<?php echo $row->id; ?>" <?php if($result->comm_city_id==$row->id){ echo 'selected'; } ?>><?php echo $row->name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Delivery Pincode</label>
                            <div class="error form_error" id="form-error-delivery_pincode"></div>
                            <input type="text" name="delivery_pincode" placeholder="Delivery Pincode" class="delivery_fields" value="<?php echo e($result->delivery_pincode); ?>" <?php if($result->same_address=='yes'){ echo 'disabled'; } ?>>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Doctor</label>
                            <div class="error form_error" id="form-error-doctor_id"></div>
                            <select name="doctor_id" id="doctor_id" >
                                <option value="">Select Doctor</option>
                                <?php foreach ($doctors as $row){ ?>
                                <option value="<?php echo $row->id; ?>" data-zone="<?php echo $row->zone; ?>" <?php if($result->doctor_id==$row->id){ echo 'selected'; } ?>><?php echo $row->fname.', '.$row->clinic_name.', '.$row->city; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>


                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Indication</label>
                            <div class="error form_error" id="form-error-indication"></div>
                            <select name="indication" id="indication">
                                <option value="">Select</option>
                                <option value="Asthma" <?php if($result->indication=='Asthma'){ echo 'selected'; } ?>>Asthma</option>
                                <option value="Bronchiectasis" <?php if($result->indication=='Bronchiectasis'){ echo 'selected'; } ?>>Bronchiectasis</option>
                                <option value="COPD" <?php if($result->indication=='COPD'){ echo 'selected'; } ?>>COPD</option>
                                <option value="NA" <?php if($result->indication=='NA'){ echo 'selected'; } ?>>NA</option>
                                <option value="Others" <?php if($result->indication=='Others'){ echo 'selected'; } ?>>Others</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Pref. Language</label>
                            <div class="error form_error" id="form-error-language"></div>
                            <select name="language" id="language">
                                <option value="Assamese" <?php if($result->language=='Assamese'){ echo 'selected'; } ?>>Assamese</option>
                                <option value="Bengali" <?php if($result->language=='Bengali'){ echo 'selected'; } ?>>Bengali</option>
                                <option value="English" <?php if($result->language=='English'){ echo 'selected'; } ?>>English</option>
                                <option value="Gujarati" <?php if($result->language=='Gujarati'){ echo 'selected'; } ?>>Gujarati</option>
                                <option value="Hindi" <?php if($result->language=='Hindi'){ echo 'selected'; } ?>>Hindi</option>
                                <option value="Kannada" <?php if($result->language=='Kannada'){ echo 'selected'; } ?>>Kannada</option>
                                <option value="Malayalam" <?php if($result->language=='Malayalam'){ echo 'selected'; } ?>>Malayalam</option>
                                <option value="Marathi" <?php if($result->language=='Marathi'){ echo 'selected'; } ?>>Marathi</option>
                                <option value="Oriya" <?php if($result->language=='Oriya'){ echo 'selected'; } ?>>Oriya</option>
                                <option value="Punjabi" <?php if($result->language=='Punjabi'){ echo 'selected'; } ?>>Punjabi</option>
                                <option value="Tamil" <?php if($result->language=='Tamil'){ echo 'selected'; } ?>>Tamil</option>
                                <option value="Telugu" <?php if($result->language=='Telugu'){ echo 'selected'; } ?>>Telugu</option>
                                <option value="Urdu" <?php if($result->language=='Urdu'){ echo 'selected'; } ?>>Urdu</option>
                            </select>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="box_title style2">Device Demo</div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Temp Device Demo Date</label>
                            <div class="error form_error" id="form-error-device_demo_date"></div>
                            <input type="text" name="device_demo_date" id="device_demo_date" class="appointment_datepicker" placeholder="Device Demo Date" readonly value="<?php echo e($result->device_demo_date); ?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Temp Device Demo Time</label>
                            <div class="error form_error" id="form-error-device_demo_time"></div>
                            <select name="device_demo_time" id="device_demo_time">
                                <option value="<?php echo e($result->device_demo_time); ?>"><?php echo e($result->device_demo_time); ?></option>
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
                                <option value="0" <?php if($result->service_device_education_freq=='0'){ echo 'selected'; } ?>>0 Days</option>
                                <option value="30" <?php if($result->service_device_education_freq=='30'){ echo 'selected'; } ?>>30 Days</option>
                                <option value="60" <?php if($result->service_device_education_freq=='60'){ echo 'selected'; } ?>>60 Days</option>
                                <option value="180" <?php if($result->service_device_education_freq=='180'){ echo 'selected'; } ?>>180 Days</option>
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
                                <input type="checkbox" name="service_disease_awareness" id="service_disease_awareness" value="yes" class="services_offered_checkbox" data-option="service_disease_awareness" <?php if($result->service_disease_awareness=='yes'){ echo 'checked'; } ?>>
                                <label for="service_disease_awareness">Disease Awareness</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <div class="error form_error" id="form-error-service_disease_awareness_freq"></div>
                            <select name="service_disease_awareness_freq" id="service_disease_awareness_freq" <?php if($result->service_disease_awareness!='yes'){ echo 'disabled'; } ?>>
                                <option value="">Select Frequency</option>
                                <option value="0" <?php if($result->service_device_education_freq=='0'){ echo 'selected'; } ?>>0 Days</option>
                                <option value="30" <?php if($result->service_disease_awareness_freq=='30'){ echo 'selected'; } ?>>30 Days</option>
                                <option value="60" <?php if($result->service_disease_awareness_freq=='60'){ echo 'selected'; } ?>>60 Days</option>
                                <option value="180" <?php if($result->service_disease_awareness_freq=='180'){ echo 'selected'; } ?>>180 Days</option>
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
                                <input type="checkbox" name="service_lifestyle_management" id="service_lifestyle_management" value="yes" class="services_offered_checkbox" data-option="service_lifestyle_management" <?php if($result->service_lifestyle_management=='yes'){ echo 'checked'; } ?>>
                                <label for="service_lifestyle_management">Lifestyle Management</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <div class="error form_error" id="form-error-service_lifestyle_management_freq"></div>
                            <select name="service_lifestyle_management_freq" id="service_lifestyle_management_freq" <?php if($result->service_lifestyle_management!='yes'){ echo 'disabled'; } ?>>
                                <option value="">Select Frequency</option>
                                <option value="0" <?php if($result->service_device_education_freq=='0'){ echo 'selected'; } ?>>0 Days</option>
                                <option value="30" <?php if($result->service_lifestyle_management_freq=='30'){ echo 'selected'; } ?>>30 Days</option>
                                <option value="60" <?php if($result->service_lifestyle_management_freq=='60'){ echo 'selected'; } ?>>60 Days</option>
                                <option value="180" <?php if($result->service_lifestyle_management_freq=='180'){ echo 'selected'; } ?>>180 Days</option>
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
                                <option value="0" <?php if($result->service_device_education_freq=='0'){ echo 'selected'; } ?>>0 Days</option>
                                <option value="30" <?php if($result->service_medical_adherence_freq=='30'){ echo 'selected'; } ?>>30 Days</option>
                                <option value="60" <?php if($result->service_medical_adherence_freq=='60'){ echo 'selected'; } ?>>60 Days</option>
                                <option value="180" <?php if($result->service_medical_adherence_freq=='180'){ echo 'selected'; } ?>>180 Days</option>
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

            <!-- End inner_boxes -->

        </div>

    </div>
    <!-- /.row -->

    <!-- This will show only for Registered Patients -->
    <?php if($result->for_approval==null && $result->approval_status=='no' ): ?>
    <div class="row" id="non_enrolment">
        <div class="my_panel form_box">

            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">Non-enrolment Reason</div>
                </div>
            </div>
                
            <!-- Start inner_boxes -->
            <form id="non_enrolment_form" action="" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="patientID" value="<?php echo e($result->id); ?>">

                <div class="inner_boxes" id="">

                    <div class="input_boxes">
                        <div class="col-sm-6">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-non_enrolment_reason"></div>
                                <input type="text" name="non_enrolment_reason" placeholder="Non-enrolment Reason" value="<?php echo e($result->non_enrolment_reason); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                </div>
            </form>
            <!-- End inner_boxes -->

        </div>
    </div>
    <!-- /.row -->
    <?php endif; ?>

    <?php echo $__env->make('admin.patients.rx_crud', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('admin.patients.appointments', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    

    


<script type="text/javascript">
$(document).ready(function() {

    $("input").prop('disabled', true);
    $("select").prop('disabled', true);
    $(".delete_icon").css({'display':'none'});
    $(".edit_details").css({'display':'none'});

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
        }else{
            $(".delivery_fields").prop('disabled', false);
        }

    });

    $("#patientApprBtn").on('click', function(){
        
        var patient_id = $(this).data('id'); 
        var patient_uid = $(this).data('uid'); 
        var patient_name = $(this).data('patient_name');
        var taskcount = $(this).data('taskcount');
        var enrolment_date = $(this).data('enrolment_date');
        var doctor_zone = $("select[name=doctor_id]").find(':selected').data('zone');

        if (typeof doctor_zone !== 'undefined') {
            $.ajax({
                type: "POST",
                url: "<?php echo URL::to('/'); ?>/gdppa/patients/patientAppr",
                data: {"_token":"<?php echo e(csrf_token()); ?>", "patient_id":patient_id, "patient_uid":patient_uid, "taskcount":taskcount, "enrolment_date":enrolment_date, "patient_name":patient_name, "doctor_zone":doctor_zone},
                dataType: 'json',
                success: function(result) {
                    window.location.reload(true);
                },
                error: function(data){
                    
                }
            });
        }else{
            alert('Doctor not selected');
        }
        

    });


});
</script>
            
<?php $__env->stopSection(); ?>    
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\jairespi\resources\views/admin/patients/view.blade.php ENDPATH**/ ?>