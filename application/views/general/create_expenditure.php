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
			<div class="page_caption">Create General Expenditure</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Information</legend></fieldset>
				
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
												<div class="form_label custom-text-label">Date*</div>
												<div>
													<input type="text"  class="date_picker form-control" id="Date" name="Date" value="<?php echo date("Y-m-d h:i:s"); ?>"  required Readonly />
													<span class="fred"><?php //echo form_error('Date'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Select Cost Center:</div>
												<div>
													<div>
														<div>
															<select  class="form-control input_l">
																<option value="">Select One</option>
																<option value="Airport">Airport</option>
																<option value="Branch">Branch</option>	<option value="merchant">Airport Bill Board</option>
															</select>
														</div>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Select Head:</div>
												<div>
													<div>
														<div>
															<select  class="form-control input_l">
																<option value="">Select One</option>
																<option value="card">Bill Board</option>
																<option value="airport">SMS</option>
																<option value="merchant">Airport Bill Board</option>
															</select>
														</div>
													</div>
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
									</table>
								</div>
							</div>

				</div>
				

				</div>

					<div class="section_left custom-section-left">
						
						<div class="col-md-8" style="margin:0px 0 10px 0;padding:0;">
							<div class="col-md-2" style="padding:0;width:85px;"><input class="btn btn-success" type="submit" name="submit" value="&nbsp;Submit&nbsp;" /></div>
							<div class="col-md-2" style="padding:0px;width:85px;"><a href="<?php /*echo $url_prefix;*/ ?>" class="btn btn-danger" type="submit" name="cancel" value="Cancel" />&nbsp;Cancel&nbsp;</a> </div>
							<div class="col-md-2" style="padding:0;"><a href="<?php /*echo $url_prefix;*/ ?>manage_branding_expenditure" class="btn btn-primary" type="submit" name="submit" value="Manage" />&nbsp;Manage&nbsp;</a></div>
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