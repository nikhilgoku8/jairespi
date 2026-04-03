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
<title>JAI Thank You for Registering</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800&family=Open+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" type="text/css" href="front/css/reset.css">
<link rel="stylesheet" type="text/css" href="front/css/style.css">
<link rel="stylesheet" type="text/css" href="front/css/responsive.css">

</head>
<body>

<div class="thankyou_body">
	<div class="img_box_desktop">
		<img src="front/images/thankyou.svg">
	</div>
	<div class="img_box_mobile">
		<img src="front/images/thankyou480.svg">
	</div>
	<div class="ctc_boxes_wrapper">
		<div class="ctc_box">
			<a href="tel:1800 2679 820" class="icon_txt">
				<span class="icon"><img src="front/images/call-icon.png"></span>
				<span class="text">1800 2679 820</span>
			</a>
		</div>
		<div class="ctc_box">
			<a href="#" class="icon_txt">
				<span class="icon"><img src="front/images/globe-icon.png"></span>
				<span class="text">www.jairespi.com</span>
			</a>
		</div>
		<div class="ctc_box">
			<span class="icon_txt">
				<span class="qr_icon"><img src="front/images/QR.png"></span>
				<span class="text">Scan this to<br> Register</span>
			</span>
		</div>
	</div>
</div>

</body>
</html><?php /**PATH /var/www/jairespi/resources/views/front/thankyou.blade.php ENDPATH**/ ?>