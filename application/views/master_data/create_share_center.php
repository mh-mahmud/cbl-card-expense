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
		
		<div id="page_create_cost_center" class="main_container page_identifier">
			<div class="page_caption">Create Share Center</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Share Center information</legend></fieldset>
				
					<div class="stitle">* Mandatory Field</div>
				<div class="left_section custom-section-left">

					
					
						<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="COST_CENTER_ID" value="<?php if( isset($edit['COST_CENTER_ID']) && $edit['COST_CENTER_ID'] ){echo $this->webspice->encrypt_decrypt($edit['COST_CENTER_ID'], 'encrypt');} ?>" />
		            
						
							<div class="panel panel-primary custom-panel">
								<div class="panel-heading custom-heading">&nbsp;</div>
								<div class="panel-body custom-body">
									<table>
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Share Center code:</div>
												<div>
													<input type="text" class="form-control" id="SHARE_CENTER_CODE" name="SHARE_CENTER_CODE" value="<?php echo set_value('SHARE_CENTER_CODE',$edit['SHARE_CENTER_CODE']); ?>" maxlength="21" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="20" data-parsley-type="number" required />
													<span class="fred"><?php echo form_error('SHARE_CENTER_CODE'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Share Center Name:</div>
												<div>
													<input type="text" class="form-control" id="SHARE_CENTER_NAME" name="SHARE_CENTER_NAME" value="<?php echo set_value('SHARE_CENTER_NAME',$edit['SHARE_CENTER_NAME']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php echo form_error('SHARE_CENTER_NAME'); ?></span>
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
							<div class="col-md-2" style="padding:0;"><a href="<?php echo $url_prefix; ?>manage_cost_center" class="btn btn-primary" type="submit" name="submit" value="Manage" />&nbsp;Manage&nbsp;</a></div>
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