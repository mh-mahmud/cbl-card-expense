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
		
		<div id="page_create_lounge_settings" class="main_container page_identifier">
			<div class="page_caption">Create Lounge settings</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Lounge settings information</legend></fieldset>
					<div class="stitle">* Mandatory Field</div>
				<div class="left_section custom-section-left">

					
					
						<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="LOUNGE_SETTING_ID" value="<?php if( isset($edit['LOUNGE_SETTING_ID']) && $edit['LOUNGE_SETTING_ID'] ){echo $this->webspice->encrypt_decrypt($edit['LOUNGE_SETTING_ID'], 'encrypt');} ?>" />
							<div class="panel panel-primary custom-panel">
								<div class="panel-heading custom-heading">&nbsp;</div>
								<div class="panel-body custom-body">
									<table>
										<tr>
											<td>
												<div class="form_label custom-text-label">Lounge Type:</div>
												<div>
													<?php
														$cost_center = $this->db->query("SELECT * FROM COST_CENTER WHERE COST_CENTER_NAME LIKE '%Airport Lounge%'")->row();
														$cost_center = $cost_center->COST_CENTER_ID;
														// dd($cost_center);
														$head = $this->db->query("SELECT * FROM TBL_HEAD WHERE COST_CENTER_ID='".$cost_center."' AND STATUS = 7")->result();
														// dd($head);
													?>
													<select name="LOUNGE_TYPE" class="form-control input_xl" required>
														<option value="">---Select One---</option>
													<?php foreach($head as $v) : ?>
														<option value="<?php echo $v->HEAD_ID ?>" <?php echo ($edit['LOUNGE_TYPE'] == $v->HEAD_ID) ? "selected" : "" ?>><?php echo $v->HEAD_TITLE; ?></option>
													<?php endforeach; ?>
													</select>
												</div>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Complementary adult no:</div>
												<div>
													<input type="text" class="form-control" id="COMPLEMENTARY_ADULT_NO" name="COMPLEMENTARY_ADULT_NO" value="<?php echo set_value('COMPLEMENTARY_ADULT_NO',$edit['COMPLEMENTARY_ADULT_NO']); ?>" maxlength="3" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="2" data-parsley-type="digits" required />
													<span class="fred"><?php echo form_error('COMPLEMENTARY_ADULT_NO'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Complementary child no:</div>
												<div>
													<input type="text" class="form-control" id="COMPLEMENTARY_CHILD_NO" name="COMPLEMENTARY_CHILD_NO" value="<?php echo set_value('COMPLEMENTARY_CHILD_NO',$edit['COMPLEMENTARY_CHILD_NO']); ?>" maxlength="3" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="2" data-parsley-type="digits"  required />
													<span class="fred"><?php echo form_error('COMPLEMENTARY_CHILD_NO'); ?></span>
												</div>
											</td>
										</tr>
										
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Per complementary adult cost:</div>
												<div>
													<input type="text" class="form-control" id="PER_COMPLEMENTARY_ADULT_COST" name="PER_COMPLEMENTARY_ADULT_COST" value="<?php echo set_value('PER_COMPLEMENTARY_ADULT_COST',$edit['PER_COMPLEMENTARY_ADULT_COST']); ?>" maxlength="7" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="6" data-parsley-type="number"  required />
													<span class="fred"><?php echo form_error('PER_COMPLEMENTARY_ADULT_COST'); ?></span>
												</div>
											</td>
										</tr>
										
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Per complementary child cost:</div>
												<div>
													<input type="text" class="form-control" id="PER_COMPLEMENTARY_CHILD_COST" name="PER_COMPLEMENTARY_CHILD_COST" value="<?php echo set_value('PER_COMPLEMENTARY_CHILD_COST',$edit['PER_COMPLEMENTARY_CHILD_COST']); ?>" maxlength="7" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="6" data-parsley-type="number"  required />
													<span class="fred"><?php echo form_error('PER_COMPLEMENTARY_CHILD_COST'); ?></span>
												</div>
											</td>
										</tr>
										
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Per on payment adult cost:</div>
												<div>
													<input type="text" class="form-control" id="PER_ON_PAYMENT_ADULT_COST" name="PER_ON_PAYMENT_ADULT_COST" value="<?php echo set_value('PER_ON_PAYMENT_ADULT_COST',$edit['PER_ON_PAYMENT_ADULT_COST']); ?>" maxlength="" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="6" data-parsley-type="number"  required />
													<span class="fred"><?php echo form_error('PER_ON_PAYMENT_ADULT_COST'); ?></span>
												</div>
											</td>
										</tr>
										
										<tr>
											<td colspan="2">
												<div class="form_label custom-text-label">Per on payment child cost:</div>
												<div>
													<input type="text" class="form-control" id="PER_ON_PAYMENT_CHILD_COST" name="PER_ON_PAYMENT_CHILD_COST" value="<?php echo set_value('PER_ON_PAYMENT_CHILD_COST',$edit['PER_ON_PAYMENT_CHILD_COST']); ?>" maxlength="7" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="6" data-parsley-type="number"  required />
													<span class="fred"><?php echo form_error('PER_ON_PAYMENT_CHILD_COST'); ?></span>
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
							<div class="col-md-2" style="padding:0px;width:85px;"><a href="<?php echo $url_prefix; ?>" class="btn btn-danger" type="submit" name="cancel" value="Cancel" />&nbsp;Cancel&nbsp;</a></div>
							<div class="col-md-2" style="padding:0;"><a href="<?php echo $url_prefix; ?>manage_lounge_settings" class="btn btn-primary" type="submit" name="submit" value="Manage" />&nbsp;Manage&nbsp;</a></div>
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