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
		
		<div id="page_create_branding_head" class="main_container page_identifier">
			<div class="page_caption">Create Branding Head</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Branding Head Information</legend></fieldset>
				
					<div class="stitle">* Mandatory Field</div>
				<div class="left_section custom-section-left">

					
					
						<input type="hidden" name="<?php //echo $this->security->get_csrf_token_name(); ?>" value="<?php //echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="ID" value="<?php //if( isset($edit['ID']) && $edit['ID'] ){echo $this->webspice->encrypt_decrypt($edit['ID'], 'encrypt');} ?>" />
		            
						
							<div class="panel panel-primary custom-panel">
								<div class="panel-heading custom-heading">&nbsp;</div>
								<div class="panel-body custom-body">
									<table>
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Branding Head Name:</div>
												<div>
													<input type="text" class="form-control" id="Head_Name" name="Head_Name" value="<?php //echo set_value('Head_Name',$edit['Head_Name']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php //echo form_error('Head_Name'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Share of Cost Center 1(%):</div>
												<div>
													<div>
														<div>
															<select  class="form-control input_l">
																<option value="">Select One</option>
																<option value="card">Card</option>
																<option value="airport">Airport</option>
																<option value="merchant">Branch</option>
															</select>
														</div>
													</div>
												</div>
												<td >
													<div>&nbsp</div>
													<input type="text" class="form-control input_s" id="Head_Name" name="Head_Name" value="<?php //echo set_value('Head_Name',$edit['Head_Name']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php //echo form_error('Head_Name'); ?></span>
												</td>
												
											</td>
											
										</tr>
										<tr>
											<td colspan="2">
												 <div class="form_label custom-text-label">Share of Cost Center 2(%):</div>
												<div>
													<div>
														<div>
															<select  class="form-control input_l">
																<option value="">Select One</option>
																<option value="card">Card</option>
																<option value="airport">Airport</option>
																<option value="merchant">Branch</option>
															</select>
														</div>
													</div>
												</div> 
												<!-- <div class="form_label custom-text-label"> Card 
												Personalization(%):</div> -->
											</td>	
											<td>
												<div>&nbsp</div>
												<div>
													<input type="text" class="form-control input_s" id="Head_Name" name="Head_Name" value="<?php //echo set_value('Head_Name',$edit['Head_Name']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php //echo form_error('Head_Name'); ?></span>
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
						
					</form>
						
						
					</div>
				
				<div class="float_clear_full">&nbsp;</div>
				
				
			</div>

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
		
	</div>
</body>
</html>