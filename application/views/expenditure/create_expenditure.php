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
		
		<div id="page_create_expenditure" class="main_container page_identifier">
			<div class="page_caption">Create General Expenditure</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Information</legend></fieldset>
				
				<div class="stitle">* Mandatory Field</div>
				<div class="left_section custom-section">

					
					
						<input type="hidden" id="token" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="GE_ID" value="<?php if( isset($edit['GE_ID']) && $edit['GE_ID'] ){echo $this->webspice->encrypt_decrypt($edit['GE_ID'], 'encrypt');} ?>" />
		            
						
							<div class="panel panel-primary custom-panel">
								<div class="panel-heading custom-heading">&nbsp;</div>
								<div class="panel-body custom-body">
									<table>
										<tr>
											<td >
												<div class="form_label custom-text-label">Cost Center Name:</div>
												<div>
													<?php
														$cost = $this->db->query("SELECT * FROM COST_CENTER WHERE STATUS = 7")->result();
													?>
													<select id="COST_CENTER_ID" name="COST_CENTER_ID" class="form-control input_xl" required>
														<option value="">---Select One---</option>
													<?php foreach($cost as $v) : ?>
														<option value="<?php echo $v->COST_CENTER_ID ?>"><?php echo $v->COST_CENTER_NAME; ?></option>
													<?php endforeach; ?>

													</select>
													<div class="cost_center_spinner spinner">&nbsp;</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Head Name:</div>
												<div>
													<?php
														$head = $this->db->query("SELECT * FROM TBL_HEAD WHERE STATUS = 7")->result();
													?>
													<select id="HEAD_ID" name="HEAD_ID" class="form-control input_xl" required>
														<!--<option value="">---Select One---</option>
													<?php foreach($head as $v) : ?>
														<option value="<?php echo $v->HEAD_ID ?>"><?php echo $v->HEAD_TITLE; ?></option>
													<?php endforeach; ?>-->

													</select>
													<div class="respective_branch_verify_spinner spinner">&nbsp;</div>
												</div>
											</td>
										</tr>
										<tr id="respective_branch" style="display:none">
									<td>
										<div class="form_label custom-text-label">Respective Branch</div>

											<?php
												$cost = $this->db->query("SELECT * FROM TBL_BRANCH WHERE STATUS = 7")->result();
											?>
											<select name="RESPECTIVE_BRANCH" class="form-control input_xl input_l">
												<option value="">---Select One---</option>
											<?php foreach($cost as $v) : ?>
												<option value="<?php echo $v->BRANCH_ID ?>"><?php echo ucwords($v->BRANCH_NAME); ?></option>
											<?php endforeach; ?>

											</select>
										</td>

								</tr>
										
										<tr>
											<td>
												<div class="form_label custom-text-label">Bill Amount*</div>
												<div>
													<input type="text" class="form-control" id="bill_amount" name="AMOUNT" value="<?php echo set_value('AMOUNT',$edit['AMOUNT']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50" data-parsley-type="digits"  required />
													<span class="fred"><?php echo form_error('AMOUNT'); ?></span>
												</div>
											</td>
										</tr>

										<tr>
											<td>
												<div class="form_label custom-text-label">Remarks</div>
												<div>
												<textarea rows="5" class="form-control" cols="50" id="REMARKS" name="REMARKS" /><?php echo set_value('REMARKS',$edit['REMARKS']); ?></textarea>
													<span class="fred"><?php echo form_error('REMARKS'); ?></span>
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