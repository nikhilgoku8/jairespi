@extends('admin.layout.master')

@section('content')     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Patient  - {{ $result->uid }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/patients'); }}">Patients</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <?php if($result->for_approval==NULL){ ?>
                        <!-- <?php //if( $result->is_edited=='yes' && $count_editedRx > 0){ ?> -->
                        <?php if( $result->is_edited=='yes'){ ?>
                        <div class="orange_filled_btn">
                            <button type="button" id="patientSbmtForApprBtn" data-id="{{ $result->id; }}" data-patient_name="{{ $result->fname }} {{ $result->mname }} {{ $result->lname }}">Submit for Approval</button>
                            <br><span>{{ date('d-M-Y H:i:s', strtotime($result->updated_at)); }}</span>
                        </div>
                        <?php } ?>
                    <?php }else if($result->for_approval=='sent' && $result->approval_status=='yes'){ ?>
                        <div class="green_filled_btn">
                            <a class="disabled">Approved</a><br><span>{{ date('d-M-Y H:i:s', strtotime($result->approval_status_date)); }}</span>
                        </div>
                    <?php }else{ ?>
                        <div class="orange_filled_btn">
                            <a class="disabled">Pending for Approval</a><br><span>{{ date('d-M-Y H:i:s', strtotime($result->for_approval_date)); }}</span>
                        </div>
                    <?php } ?>
                    
                    <div class="blue_filled_btn"><a href="gdppa/patients">Back</a></div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <div class="row">

        <div class="my_panel form_box">

            @if(Session::has('success'))
                <div class="alert alert-success">{{Session::get('success')}}</div>
            @endif
            @if(Session::has('error'))
                <div class="alert alert-danger">{{Session::get('error')}}</div>
            @endif
                
            <form id="data_form" action="" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="dataID" value="{{ $result->id; }}">
            <input type="hidden" name="patient_uid" value="{{ $result->uid; }}">
            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="title_text">
                        <div class="title">Edit Patient</div>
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
                            <input type="text" name="fname" placeholder="First Name" value="{{ $result->fname }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Middle Name</label>
                            <div class="error form_error" id="form-error-mname"></div>
                            <input type="text" name="mname" placeholder="Middle Name" value="{{ $result->mname }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Last Name</label>
                            <div class="error form_error" id="form-error-lname"></div>
                            <input type="text" name="lname" placeholder="Last Name" value="{{ $result->lname }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Guardian Name</label>
                            <div class="error form_error" id="form-error-guardian_name"></div>
                            <input type="text" name="guardian_name" placeholder="Guardian Name" value="{{ $result->guardian_name }}">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>
                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>DOB</label>
                            <div class="error form_error" id="form-error-dob"></div>
                            <input type="text" name="dob" id="dob" placeholder="DOB" class="datepicker" value="{{ $result->dob }}" readonly>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Age</label>
                            <div class="error form_error" id="form-error-age"></div>
                            <input type="number" min="0" name="age" id="age" placeholder="Age" value="{{ $result->age }}">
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
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>
                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Mobile</label>
                            <div class="error form_error" id="form-error-mobile_no"></div>
                            <input type="hidden" name="existing_mobile_no" value="{{ $result->mobile_no }}">
                            <input type="text" name="mobile_no" placeholder="Mobile" value="{{ $result->mobile_no }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Alt Mobile</label>
                            <div class="error form_error" id="form-error-mobile_alt_no"></div>
                            <input type="text" name="mobile_alt_no" placeholder="Alt Mobile" value="{{ $result->mobile_alt_no }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Email</label>
                            <div class="error form_error" id="form-error-email"></div>
                            <input type="text" name="email" placeholder="Email" value="{{ $result->email }}">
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
                            <input type="text" name="comm_address" id="comm_address" placeholder="Communication Address" value="{{ $result->comm_address }}">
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
                            <input type="text" name="comm_pincode" id="comm_pincode" placeholder="Communication Pincode" value="{{ $result->comm_pincode }}">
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
                            <input type="text" name="delivery_address" id="delivery_address" placeholder="Delivery Address" class="delivery_fields" value="{{ $result->delivery_address }}" <?php if($result->same_address=='yes'){ echo 'disabled'; } ?>>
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
                            <input type="text" name="delivery_pincode" id="delivery_pincode" placeholder="Delivery Pincode" class="delivery_fields" value="{{ $result->delivery_pincode }}" <?php if($result->same_address=='yes'){ echo 'disabled'; } ?>>
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Doctor</label>
                            <div class="error form_error" id="form-error-doctor_id"></div>
                            <input type="hidden" name="doctor_zone" id="doctor_zone">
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
                    <div class="clr"></div>
                </div>

                <div class="box_title style2">Device Demo</div>

                <div class="input_boxes">
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Temp Device Demo Date</label>
                            <div class="error form_error" id="form-error-device_demo_date"></div>
                            <input type="text" name="device_demo_date" id="device_demo_date" class="appointment_datepicker" placeholder="Device Demo Date" readonly value="{{ $result->device_demo_date }}" disabled>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>Temp Device Demo Time</label>
                            <div class="error form_error" id="form-error-device_demo_time"></div>
                            <select name="device_demo_time" id="device_demo_time" disabled>
                                <option value="{{ $result->device_demo_time }}" >{{ $result->device_demo_time }}</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-sm-4">
                        <div class="input_box">
                            <label>&nbsp;</label><br>
                            @if(count($patient_rx) > 0)
                                <a href="{{ url('gdppa/appointments/book/'.$result->id); }}">Book an Appointment</a>
                            @else
                                Please upload an RX
                            @endif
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
    @if($result->for_approval==null && $result->approval_status=='no' )
    <div class="row" id="non_enrolment">
        <div class="my_panel form_box">

            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">Non-enrolment Reason</div>
                </div>
            </div>
                
            <!-- Start inner_boxes -->
            <form id="non_enrolment_form" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="dataID" value="{{ $result->id; }}">

                <div class="inner_boxes" id="">

                    <div class="input_boxes">
                        <div class="col-sm-6">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-non_enrolment_reason"></div>
                                <select name="non_enrolment_reason" id="non_enrolment_reason">
                                    <option value="Not Responding" @if($result->non_enrolment_reason == 'Not Responding') {{'selected'}} @endif>Not Responding</option>
                                    <option value="Rx Awaited" @if($result->non_enrolment_reason == 'Rx Awaited') {{'selected'}} @endif>Rx Awaited</option>
                                    <option value="Wrong Number" @if($result->non_enrolment_reason == 'Wrong Number') {{'selected'}} @endif>Wrong Number</option>
                                    <option value="Not Interested" @if($result->non_enrolment_reason == 'Not Interested') {{'selected'}} @endif>Not Interested</option>
                                    <option value="Other Brand OR Device" @if($result->non_enrolment_reason == 'Other Brand OR Device') {{'selected'}} @endif>Other Brand OR Device</option>
                                    <option value="Lupin Team" @if($result->non_enrolment_reason == 'Lupin Team') {{'selected'}} @endif>Lupin Team</option>
                                    <option value="Language barrier" @if($result->non_enrolment_reason == 'Language barrier') {{'selected'}} @endif>Language barrier</option>
                                    <option value="Doctor Himself" @if($result->non_enrolment_reason == 'Doctor Himself') {{'selected'}} @endif>Doctor Himself</option>
                                    <option value="No WhatsApp" @if($result->non_enrolment_reason == 'No WhatsApp') {{'selected'}} @endif>No WhatsApp</option>
                                    <option value="Duplicate Rx" @if($result->non_enrolment_reason == 'Duplicate Rx') {{'selected'}} @endif>Duplicate Rx</option>
                                    <option value="Cropped Rx" @if($result->non_enrolment_reason == 'Cropped Rx') {{'selected'}} @endif>Cropped Rx</option>
                                    <option value="Wrong Document" @if($result->non_enrolment_reason == 'Wrong Document') {{'selected'}} @endif>Wrong Document</option>
                                    <option value="Ringing" @if($result->non_enrolment_reason == 'Ringing') {{'selected'}} @endif>Ringing</option>
                                    <option value="Switch off" @if($result->non_enrolment_reason == 'Switch off') {{'selected'}} @endif>Switch off</option>
                                    <option value="Busy" @if($result->non_enrolment_reason == 'Busy') {{'selected'}} @endif>Busy</option>
                                    <option value="No incoming " @if($result->non_enrolment_reason == 'No incoming ') {{'selected'}} @endif>No incoming </option>
                                    <option value="Network issue" @if($result->non_enrolment_reason == 'Network issue') {{'selected'}} @endif>Network issue</option>
                                    <option value="Invalid number " @if($result->non_enrolment_reason == 'Invalid number ') {{'selected'}} @endif>Invalid number </option>
                                    <option value="Out of service" @if($result->non_enrolment_reason == 'Out of service') {{'selected'}} @endif>Out of service</option>
                                    <option value="Call disconnect" @if($result->non_enrolment_reason == 'Call disconnect') {{'selected'}} @endif>Call disconnect</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <input type="submit" name="submit" id="submit" value="Add" class="btn btn-primary">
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
    @endif


    @include('admin.patients.rx_crud')

    @include('admin.patients.appointments')

    <div class="row" id="no_demo">
        <div class="my_panel form_box">

            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">No Demo Reason</div>
                </div>
            </div>

            @if(Session::has('success'))
                <div class="alert alert-success">{{Session::get('success')}}</div>
            @endif
            @if(Session::has('error'))
                <div class="alert alert-danger">{{Session::get('error')}}</div>
            @endif
                
            <!-- Start inner_boxes -->
            <form id="no_demo_form" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="dataID" value="{{ $result->id; }}">

                <div class="inner_boxes" id="">

                    <div class="input_boxes">
                        <div class="col-sm-6">
                            <div class="input_box">
                                <div class="error form_error" id="form-error-no_demo_reason"></div>
                                <select name="no_demo_reason" id="no_demo_reason">
                                    <option value="" disabled>Select Reason</option>
                                    <option value="Not Interested" @if($result->no_demo_reason == "Demo Don't Want") {{'selected'}} @endif>Demo Don't Want</option>
                                    <option value="Not Interested" @if($result->no_demo_reason == 'No Whatapp') {{'selected'}} @endif>No Whatapp</option>
                                    <option value="Not Responding" @if($result->no_demo_reason == 'Not Responding') {{'selected'}} @endif>Not Responding</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input_box">
                                <input type="submit" name="submit" id="submit" value="Add" class="btn btn-primary">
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

    {{-- @include('admin.patients.recording_crud') --}}
    
    {{-- @include('admin.patients.pop_crud') --}}
    

    @if($result->for_approval=='sent' && $result->approval_status=='yes' )
        @include('admin.patients.dropout_request')
    @endif
    


    


<script type="text/javascript">
$(document).ready(function() {

    <?php if($result->dropout_status=='yes'){ ?>
            $("input").prop('disabled', true);
            $("select").prop('disabled', true);
            $(".delete_icon").css({'display':'none'});
            $(".edit_details").css({'display':'none'});
    <?php } ?>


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
                window.location.reload(true);
                //location.href="<?php echo URL::to('/'); ?>/gdppa/patients/";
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

    $("#non_enrolment_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/updateNonEnrolment",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                window.location.reload(true);
                //location.href="<?php echo URL::to('/'); ?>/gdppa/patients/";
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

    $("#no_demo_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/updateNoDemo",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                window.location.reload(true);
                //location.href="<?php echo URL::to('/'); ?>/gdppa/patients/";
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
            data: {"_token":"{{ csrf_token() }}", "state_id":state_id},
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
            data: {"_token":"{{ csrf_token() }}", "state_id":state_id},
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

    $("#patientSbmtForApprBtn").on('click', function(){
        
        var patient_id = $(this).data('id'); 
        var patient_name = $(this).data('patient_name');

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/patientSbmtForAppr",
            data: {"_token":"{{ csrf_token() }}", "patient_id":patient_id, "patient_name":patient_name},
            dataType: 'json',
            success: function(result) {
                window.location.reload(true);
            },
            error: function(data){
                
            }
        });

    });


});
</script>
            
@endsection    