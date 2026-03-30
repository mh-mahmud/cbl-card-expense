<!DOCTYPE html>
<html lang="en">
<head>
	<title><?php echo $this->webspice->settings()->domain_name; ?>: Welcome</title>
	<meta name="keywords" content="" />
	<meta name="description" content="" />
	
	<?php include(APPPATH."views/global.php"); ?>
</head>

<body>
	<div id="wrapper">
		<div><?php include(APPPATH."views/header.php"); ?></div>
		
		<div id="page_create_user" class="main_container page_identifier">
			<div class="page_caption">Create Merchant</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Merchant Information</legend></fieldset>
				
					<div class="stitle">* Mandatory Field</div>
				<div class="left_section custom-section">

					
					
						<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="MERCHANT_ID" value="<?php if( isset($edit['MERCHANT_ID']) && $edit['MERCHANT_ID'] ){echo $this->webspice->encrypt_decrypt($edit['MERCHANT_ID'], 'encrypt');} ?>" />
		            
						
							<div class="panel panel-primary custom-panel">
								<div class="panel-heading custom-heading">&nbsp;</div>
								<div class="panel-body custom-body">
									<table>
										<tr>
											<td>
												<div class="form_label custom-text-label">Merchant Name*</div>
												<div>
													<input type="text" class="form-control" id="MERCHANT_NAME" name="MERCHANT_NAME" value="<?php echo set_value('MERCHANT_NAME',$edit['MERCHANT_NAME']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-minlength="3" data-parsley-maxlength="50"  required />
													<span class="fred"><?php echo form_error('MERCHANT_NAME'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Account No*</div>
												<div>
													<input type="text" class="form-control" id="ACCOUNT_NO" name="ACCOUNT_NO" value="<?php echo set_value('ACCOUNT_NO',$edit['ACCOUNT_NO']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50" data-parsley-minlength="5"  required />
													<span class="fred"><?php echo form_error('ACCOUNT_NO'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Phone*</div>
												<div>
													<input type="text" class="form-control" id="PHONE" name="PHONE" value="<?php echo set_value('PHONE',$edit['PHONE']); ?>" maxlength="12" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="11" data-parsley-minlength="5" data-parsley-type="digits"  required />
													<span class="fred"><?php echo form_error('PHONE'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Email*</div>
												<div>
													<input type="email" class="form-control" id="EMAIL" name="EMAIL" value="<?php echo set_value('EMAIL',$edit['EMAIL']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php echo form_error('EMAIL'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Address*</div>
												<div>
													<textarea class="form-control" rows="10" cols="50" id="ADDRESS" name="ADDRESS" data-parsley-validation-threshold="0" data-parsley-trigger="keyup"  required /><?php echo set_value('ADDRESS',$edit['ADDRESS']); ?></textarea>
													<span class="fred"><?php echo form_error('ADDRESS'); ?></span>
												</div>
											</td>
										</tr>
									</table>
								</div>
							</div>

				</div>
				

				</div>

					<div class="section_left custom-section-left">
						
						<div class="col-md-8" style="margin:0px 0 10px 0;padding:0;">
							<div class="col-md-2" style="padding:0;width:85px;"><input class="btn btn-success" type="submit" name="submit" value="&nbsp;Submit&nbsp;" /></div>
							<div class="col-md-2" style="padding:0;"><a href="<?php echo $url_prefix; ?>manage_merchant" class="btn btn-primary" type="submit" name="submit" value="Manage" />&nbsp;Manage&nbsp;</a></div>
						</div>
						
					</form>
						
						
					</div>
				
				<div class="float_clear_full">&nbsp;</div>
				
				
			</div>

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
		
	</div>
</body>
</html>