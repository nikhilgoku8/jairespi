<!DOCTYPE html>
<html>
<head>
<base href="<?php echo e(URL::to('/')); ?>/">
<script type="text/javascript">
var BaseUrl = {};
BaseUrl.siteRoot = "<?php echo e(URL::to('/')); ?>/";
</script>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>JAI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<!-- Custom Fonts -->
<link href="<?php echo e(asset('front/css/font-awesome.min.css')); ?>" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800&family=Open+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" type="text/css" href="front/css/reset.css">
<link rel="stylesheet" type="text/css" href="front/css/style.css">
<link rel="stylesheet" type="text/css" href="front/css/responsive.css">


<!-- Bootstrap Core CSS -->
<link href="<?php echo e(asset('front/css/bootstrap.min.css')); ?>" rel="stylesheet">

<!--Datepicker-->
<link href="<?php echo e(asset('front/css/bootstrap-datetimepicker.min.css')); ?>" rel="stylesheet">

</head>

<body>

<div class="main_body">

	<div class="mobile_header">
		<img src="front/images/lupin-bg-mobile.jpg">
	</div>
	<div class="form_wrapper">
		<div class="form_box">
			<form action="" method="POST" id="register_form" enctype="multipart/form-data">
		      <?php echo csrf_field(); ?>
				<div class="col-sm-12">
					<div class="logo_box padd_control">
						<img src="front/images/jai-logo-transparent-500.png">
					</div>
				</div>
				<div class="col-sm-12">
					<div class="hash_img padd_control">
						<img src="front/images/hashtag.png">
					</div>
				</div>
				<div class="col-sm-12">
					<div class="indias_no1 padd_control">
						<span>India's 1st Digital Asthma Educator</span>
					</div>
				</div>
				<div class="col-sm-12">
					<div class="title padd_control">Patient Registration</div>
				</div>
				<div class="col-sm-12">
					<div class="language_box padd_control">
						<label>Preferred Languages</label>
						<div class="error form_error" id="form-error-language"></div>
						<select name="language" id="language">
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
				<div class="col-sm-12">
					<div class="form_input padd_control">
						<label>First Name</label>
						<div class="error form_error" id="form-error-fname"></div>
						<input type="text" name="fname" placeholder="First Name">
					</div>
				</div>
				<div class="col-sm-12">
					<div class="form_input padd_control">
						<label>Last Name</label>
						<div class="error form_error" id="form-error-lname"></div>
						<input type="text" name="lname" placeholder="Last Name">
					</div>
				</div>
				<div class="col-sm-12">
					<div class="form_input padd_control">
						<label>Mobile Number</label>
						<div class="error form_error" id="form-error-mobile_no"></div>
						<input type="text" name="mobile_no" placeholder="10 Digit Number Accepted">
					</div>
				</div>
				<div class="col-sm-12">
					<div class="form_input padd_control">
						<label>Device Demo Apt Date</label>
						<div class="error form_error" id="form-error-device_demo_date"></div>
						<input type="text" name="device_demo_date" id="device_demo_date" class="appointment_datepicker" placeholder="Select date" autocomplete="0" readonly>
					</div>
				</div>
				<div class="col-sm-12">
					<div class="form_input padd_control">
						<label>Device Demo Time Slot</label>
						<div class="error form_error" id="form-error-device_demo_time"></div>
                        <select name="device_demo_time" id="device_demo_time">
                            <option value="">Select Time Slot</option>
                        </select>
					</div>
				</div>
				<div class="col-sm-12">
					<div class="form_input padd_control">
						<div class="error form_error" id="form-error-prescription_file"></div>
						<label for="prescription">Upload Prescription</label>
						<input type="file" name="prescription_file" id="prescription_file">
					</div>
				</div>
				<div class="col-sm-12">
					<div class="padd_control">
						<div class="error form_error" id="form-error-i_agree"></div>
						<div class="terms_conditn">
							<input type="checkbox" name="i_agree" id="i_agree" value="yes">
							<label for="i_agree" class="i_agree">I hereby agree with all terms and conditions.</label>
							<a class="policy_popup">Read Policy...</a>
						</div>
					</div>
				</div>
				<!-- <div class="col-sm-12">
					<div class="captcha_box padd_control">
						<script src='https://www.google.com/recaptcha/api.js' async defer></script>
						<div class="g-recaptcha" data-sitekey="== Your site Key =="></div>
					</div>
				</div> -->
				<div class="col-sm-12">
					<div class="submit_box padd_control">
						<button type="submit">Submit</button>
					</div>
				</div>
				<div class="col-sm-12">
					<div id="form_login_notification"></div>
				</div>

				<div class="col-sm-12">
					<div class="last_box padd_control">
						<span class="text">A Patient Support Initiative by Lupin Limited</span>
						<span class="lupin_logo">
							<img src="front/images/lupin-logo.png">
						</span>
					</div>
				</div>
				<div class="clr"></div>
			</form>
		</div>
	</div>

	<?php echo $__env->make('front.inc_terms', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</div>


<script src="front/js/jquery.3.6.min.js"></script>

<!-- Bootstrap Core JavaScript -->
<script src="<?php echo e(asset('front/js/bootstrap.min.js')); ?>"></script>

<script>
	
$(document).ready(function(){

	$(".policy_popup").on('click', function(){
		$(".policy_wrapper").fadeIn();
	});
	$(".close_popup").on('click', function(){
		$(".policy_wrapper").fadeOut();
	});

	$('.policy_wrapper').on('click', function(e){
        if ( $(e.target).is('.policy_wrapper') ) {
            $(".policy_wrapper").fadeOut();
        }
    });

    $("#device_demo_date").on('change',(function(e){
        var appointment_date = $(this).val();
        var appointment_type = 'device_demo';

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/getData_timeSlots",
            data: {"_token":"<?php echo e(csrf_token()); ?>", "appointment_date":appointment_date, "appointment_type":appointment_type},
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


	$("#register_form").on('submit',(function(e){
    	e.preventDefault();
    	$(".form_error").html("");
    	$(".form_error").removeClass("alert alert-danger");

	    $.ajax({
	        type: "POST",
	        url: "<?php echo URL::to('/'); ?>/register_process",
	        data:  new FormData(this),
	        dataType: 'json',
	        cache: false,
	        contentType: false,
	        processData: false,
	        success: function(result) {
	            location.href = "<?php echo URL::to('/'); ?>/thankyou";
	        },
	        error: function(data){
	            var responseData = data.responseJSON;        
	            if(responseData.error_type=='login'){
	            	$("#form_login_notification").addClass('form_login_error');
	            	$("#form_login_notification").html(responseData.message);
	            }else if(responseData.error_type=='form'){
	            	jQuery.each( responseData.errors, function( i, val ) {
				    	$("#form-error-"+i).html(val);
				    	$("#form-error-"+i).addClass('alert alert-danger');
					});
	            }
	        }
	    });

	}));

});

</script>

<!--Start calender -->
<script src="<?php echo e(asset('front/js/bootstrap-datetimepicker.js')); ?>"></script>
<script type="text/javascript">  
  $('.datepicker').datetimepicker({
    weekStart: 1,
    todayBtn:  1,
    autoclose: 1,
    todayHighlight: 1,
    startView: 2,
    minView: 2,
    forceParse: 0,
    format: 'yyyy-mm-dd'
  });

  $('.future_datepicker').datetimepicker({
    startDate: new Date(),
    weekStart: 1,
    todayBtn:  1,
    autoclose: 1,
    todayHighlight: 1,
    startView: 2,
    minView: 2,
    forceParse: 0,
    format: 'yyyy-mm-dd'
  });

  var start_date = new Date();
  start_date.setDate(start_date.getDate() + 3);
  $('.appointment_datepicker').datetimepicker({
    //startDate: start_date,
    startDate:new Date(),
    weekStart: 1,
    todayBtn:  1,
    autoclose: 1,
    todayHighlight: 1,
    startView: 2,
    minView: 2,
    forceParse: 0,
    format: 'yyyy-mm-dd',
    daysOfWeekDisabled: [0]
  });
  
</script>
<!-- End calender -->

</body>
</html><?php /**PATH C:\laragon\www\jairespi\resources\views/front/home.blade.php ENDPATH**/ ?>