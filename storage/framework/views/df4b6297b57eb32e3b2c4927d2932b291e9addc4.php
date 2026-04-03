<!DOCTYPE html>
<html>
<body>

<table style="width:700px;font-family:Arial;" align="center">
  <tr>
	<td style="width:100%;background:#c6d5ff;padding:50px;border-radius:50px;overflow:hidden;">
		<table style="width:100%;font-family:Arial">
			<tr>
				<td style="text-align:center;padding:50px;background:#ffffff;border-radius:50px;overflow:hidden;">
					<table style="width:100%;font-family:Arial">
						<!-- <tr>
							<td style="text-align:center;border-bottom: 1px solid #ededed;">
								<img src="logo.jpg">
							</td>
						</tr> -->
						<tr>
							<td style="text-align:center;">
								<p style="font-size:22px;padding:15px 0;margin:0;">Password Reset</p>
							</td>
						</tr>
						<tr>
							<td style="text-align:center;">
								<p style="text-align:center;font-size:16px;text-decoration:underline">Dear <?php echo e($AdminName); ?></p>
							</td>
						</tr>
						<tr>
							<td style="text-align:center;padding: 15px 0;">
								<p style="font-size: 14px;padding: 10px 25px;">Your password has been reset. Your new password is <strong><?php echo e($AdminPassword); ?></strong></p>	
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</td>    
  </tr>
</table>

</body>
</html><?php /**PATH /var/www/jairespi/resources/views/admin/mail/password_reset.blade.php ENDPATH**/ ?>