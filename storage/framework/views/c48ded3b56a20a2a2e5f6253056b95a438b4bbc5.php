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
						<tr>
							<td style="text-align:center;">
								<p style="font-size:22px;padding:15px 0;margin:0;">Dear Drug Safety Team,</p>
							</td>
						</tr>
						<tr>
							<td style="text-align:center;">
								<p style="text-align:center;font-size:16px;text-decoration:underline">Please kindly find the attached file for JAIRESPI Pharmacovigilance Report: <br><br>Adverse Event ID - <?php echo e($adverseID); ?> for patient <?php echo e($patientUID); ?></p>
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
</html><?php /**PATH /var/www/jairespi/resources/views/admin/mail/adverse_approved.blade.php ENDPATH**/ ?>