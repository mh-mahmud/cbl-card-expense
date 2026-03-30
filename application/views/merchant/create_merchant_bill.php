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
			<div class="page_caption">Create Merchant bill Information</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Merchant Information</legend></fieldset>
				
					<div class="stitle">* Mandatory Field</div>
				<div class="left_section custom-section">

					
					
						<input type="hidden" name="<?php //echo $this->security->get_csrf_token_name(); ?>" value="<?php //echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="ID" value="<?php //if( isset($edit['ID']) && $edit['ID'] ){echo $this->webspice->encrypt_decrypt($edit['ID'], 'encrypt');} ?>" />
		            
						
							<div class="panel panel-primary custom-panel">
								<div class="panel-heading custom-heading">&nbsp;</div>
								<div class="panel-body custom-body">
									<table>
										<tr>
											<td>
												<div class="col-md-5" style="padding-right:0;width:120px">
													<span style="font-size:14px">Select Merchant: </span>
												</div>
												<div class="col-md-7" style="padding-left:0;padding-bottom:0;margin:0">
													<select class="form-control">
														<option value="">Select one</option>
														<option value="Westin">The Westin Dhaka</option>
														<option value="Radisson">Radisson Blu Chittagong Bay View</option>
													</select>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Date*</div>
												<div>
													<input type="text"  class="date_picker form-control" id="Date" name="Date" value="<?php //echo set_value('Date',$edit['Date']); ?>"  required />
													<span class="fred"><?php //echo form_error('Date'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Client ID*</div>
												<div>
													<input type="text" class="form-control" id="CLIENT_ID" name="CLIENT_ID" value="<?php //echo set_value('CLIENT_ID',$edit['CLIENT_ID']); ?>" maxlength="21" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="20" required />
													<span class="fred"><?php //echo form_error('CLIENT_ID'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Card NO*</div>
												<div>
													<input type="text" class="form-control" id="CARD_NO" name="CARD_NO" value="<?php //echo set_value('CARD_NO',$edit['CARD_NO']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php //echo form_error('CARD_NO'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Bill No*</div>
												<div>
													<input type="text" class="form-control" id="Bill_No" name="Bill_No" value="<?php //echo set_value('Bill_No',$edit['Bill_No']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php //echo form_error('Bill_No'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Bill Amount*</div>
												<div>
													<input type="text" class="form-control" id="Bill_Amount" name="Bill_Amount" value="<?php //echo set_value('Bill_Amount',$edit['Bill_Amount']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php //echo form_error('Bill_Amount'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Remarks</div>
												<div>
													<input type="text" class="form-control" id="Remarks" name="Remarks" value="<?php //echo set_value('Remarks',$edit['Remarks']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php //echo form_error('Remarks'); ?></span>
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
							<div class="col-md-2" style="padding:0px;width:85px;"><a href="<?php //echo $url_prefix; ?>" class="btn btn-danger" type="submit" name="cancel" value="Cancel" />&nbsp;Cancel&nbsp;</a></div>
							<div class="col-md-2" style="padding:0;"><a href="<?php //echo $url_prefix; ?>manage_branding_expenditure" class="btn btn-primary" type="submit" name="submit" value="Manage" />&nbsp;Manage&nbsp;</a></div>
						</div>
						
					</for>
						
						
					</div>
				
				<div class="float_clear_full">&nbsp;</div>
				
				
			</div>

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
		
	</div>
</body>
</html>