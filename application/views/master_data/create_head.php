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
		
		<div id="page_create_head" class="main_container page_identifier">
			<div class="page_caption">Create Head</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Head Information</legend></fieldset>
				
					<div class="stitle">* Mandatory Field</div>
				<div class="left_section custom-section-left">

					
					
						<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="HEAD_ID" value="<?php if( isset($edit['HEAD_ID']) && $edit['HEAD_ID'] ){echo $this->webspice->encrypt_decrypt($edit['HEAD_ID'], 'encrypt');} ?>" />
		            
						
							<div class="panel panel-primary custom-panel">
								<div class="panel-heading custom-heading">&nbsp;</div>
								<div class="panel-body custom-body">
									<table>
										<tr>
											<td >
												<div class="form_label custom-text-label">Nature:</div>
												<div>
													<div>
					                                <div>
					                                	<select class="form-control input_xl" name="NATURE" required >
					                                		<option value="">---Select One---</option>	
					                                		<option value="Expence" <?php echo (set_value('NATURE', $edit['NATURE'])=='Expence')?'selected':'';?>>Expence</option>	
					                                		<option value="Income"  <?php echo (set_value('NATURE', $edit['NATURE'])=='Income')?'selected':'';?>>Income</option>
					                                	</select>   
					                                </div>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td >
												<div class="form_label custom-text-label">Cost Center:</div>
												<div>
													<?php
														$cost = $this->db->query("SELECT * FROM COST_CENTER WHERE STATUS = 7")->result();
													?>
													<select name="COST_CENTER_ID" class="form-control input_xl" required>
														<option value="">---Select One---</option>
													<?php foreach($cost as $v) : ?>
														<option value="<?php echo $v->COST_CENTER_ID ?>"><?php echo $v->COST_CENTER_NAME; ?></option>
													<?php endforeach; ?>

													</select>
												</div>
											</td>
										</tr>
										<tr>
											<td >
												<div class="form_label custom-text-label">Head Name:</div>
												<div>
													<input type="text" class="form-control" class="input_l" id="HEAD_TITLE" name="HEAD_TITLE" value="<?php echo set_value('HEAD_TITLE',$edit['HEAD_TITLE']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php echo form_error('HEAD_TITLE'); ?></span>
												</div>
											</td>
										</tr>
									</table>
								</div>
							</div>

				</div>
				
					<div class="section_left custom-section-left">
						
						<div class="col-md-8" style="margin:0px 0 10px 0;padding:0;">
							<div class="col-md-2" style="padding:0;width:85px;"><input class="btn btn-success" type="submit" name="submit" value="&nbsp;Submit&nbsp;" /></div>
							<!-- <div class="col-md-2" style="padding:0px;width:85px;"><a href="<?php /*echo $url_prefix;*/ ?>" class="btn btn-danger" type="submit" name="cancel" value="Cancel" />&nbsp;Cancel&nbsp;</a></div> -->
							<!-- <div class="col-md-2" style="padding:0;"><a href="<?php /*echo $url_prefix;*/ ?>manage_branding_expenditure" class="btn btn-primary" type="submit" name="submit" value="Manage" />&nbsp;Manage&nbsp;</a></div> -->
						</div>
					</div>
					</form>
						
						
					</div>
				
				<div class="float_clear_full">&nbsp;</div>
				
				
			</div>

	
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
		
	</div>
</body>
</html>