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
			<div class="page_caption">Create Distribution</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Distribution Information</legend></fieldset>

					<div class="stitle">* Mandatory Field</div>

					<p style="text-align:center;color:#ce1e28"><?php if(isset($array_sum_fault)) echo $array_sum_fault; ?></p>

					<div class="left_section custom-section-left">



					<input type="hidden" id="token" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
					<input type="hidden" name="ID" value="<?php if( isset($edit['ID']) && $edit['ID'] ){echo $this->webspice->encrypt_decrypt($edit['ID'], 'encrypt');} ?>" />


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
												</div>
											</td>
										</tr>
								<tr>
									<td>
										<div class="form_label custom-text-label">Type:</div>
										<div>
											<select id="dropdown_type" name="TYPE" class="form-control input_l" required>
												<option value="">Select One</option>
												<option value="fixed">Fixed</option>
												<option value="variable">Variable</option>
												<option value="na">N/A</option>
											</select>
										</div>
									</td>
								</tr>

								<tr class="section_fixed" style="display:none;">
									<td >
										<div class="form_label custom-text-label">Amount:</div>
										<div>
											<input type="text" class="form-control" id="AMOUNT" name="AMOUNT" value="<?php //echo set_value('amount',$edit['AMOUNT']); ?>" maxlength="15" data-parsley-type="digits" />
											<span class="fred"><?php echo form_error('amount'); ?></span>
										</div>
									</td>
								</tr>


								<tr class="section_variable_main_panel" style="display:none;">
									<td>
										<div class="form_label custom-text-label">Sub Head:</div>
										<div>
											<input type="text" class="txt_sub_head form-control" id="" name="SUBHEAD[]" value="<?php /*echo set_value('sub_head_1',$edit['SUB_HEAD_1']);*/ ?>" maxlength="100" />
											<span class="fred"><?php echo form_error('sub_head_1'); ?></span>
										</div>
									</td>
									<td>
										<div class="form_label custom-text-label" style="margin-left: 15px;">Amount:</div>
										<div>
											<input type="text" class="txt_value form-control input_s" style="margin-left: 15px;" id="" name="SUB_HEAD_VALUE[]" value="<?php /*echo set_value('sub_head_amount_1',$edit['SUB_HEAD_AMOUNT_1']);*/ ?>" maxlength="15" data-parsley-type="digits" />
											<span class="fred"><?php echo form_error('sub_head_amount_1'); ?></span>
										</div>
									</td>
								</tr>

								

								<tr class="section_variable_btn" style="display:none;">
									<td>
										<input type="button" value="Add Variable" class="btn btn-danger" id="button"/>
									</td>
								</tr>


							</table>
						</div>
					</div>

					</div>
					<div class="right_section custom-section-right">
					<div class="panel panel-primary custom-panel">
						<div class="panel-heading custom-heading">&nbsp;</div>
						<div class="panel-body custom-body">
							<table>
								<tr id="add_another">
									<td>
										<div class="form_label custom-text-label"><br>Share of Head (%):</div>
										<div>
											<?php
												$cost = $this->db->query("SELECT * FROM TBL_SHARE_CENTER WHERE STATUS = 7")->result();
											?>
											<select name="COST_CENTER_HAED_ID[]" class="form-control input_xl input_l" required >
												<option value="">---Select One---</option>
												<option value="<?php echo $this->webspice->settings()->all_branch_head_code; ?>">All Branches</option>
												<option value="<?php echo $this->webspice->settings()->respective_branch_head_code; ?>">Respective Branch</option>
											<?php foreach($cost as $v) : ?>
												<option value="<?php echo $v->SHARE_CENTER_ID ?>"><?php echo ucwords($v->SHARE_CENTER_NAME); ?></option>
											<?php endforeach; ?>

											</select>
										</div>
										<td>
											<div class="form_label custom-text-label"><br>Percentage</div>
											<input type="text" class="form-control input_s" id="head_percentage" name="HEAD_PERCENTAGE[]" value="<?php //echo set_value('Head_Name',$edit['Head_Name']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50" required />
											<span class="fred"><?php echo form_error('Head_Name'); ?></span>
										</td>

									</td>

								</tr>
								<tr class="main_head_section" style="display:none;">
									<td>
										<div class="form_label custom-text-label"><br>Share of Head (%):</div>

											<?php
												$cost = $this->db->query("SELECT * FROM TBL_SHARE_CENTER WHERE STATUS = 7")->result();
											?>
											<select name="COST_CENTER_HAED_ID[]" class="form-control input_xl input_l">
												<option value="">---Select One---</option>
												<option value="<?php echo $this->webspice->settings()->all_branch_head_code; ?>">All Branches</option>
												<option value="<?php echo $this->webspice->settings()->respective_branch_head_code; ?>">Respective Branch</option>
											<?php foreach($cost as $v) : ?>
												<option value="<?php echo $v->SHARE_CENTER_ID ?>"><?php echo ucwords($v->SHARE_CENTER_NAME); ?></option>
											<?php endforeach; ?>

											</select>

										</td>
										
										
										<td>
											<div class="form_label custom-text-label"><br>Percentage:</div>
											<input type="text" class="form-control input_s" id="head_percentage" name="HEAD_PERCENTAGE[]" value="<?php //echo set_value('Head_Name',$edit['Head_Name']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  />
											<span class="fred"><?php echo form_error('HEAD_PERCENTAGE'); ?></span>
										</td>
										
										
										
								</tr>
								

								<tr >
									<td><br>
										<input type="button" value="Add Head" class="btn btn-danger" id="button_another"/>
									</td>
								</tr>
							</table>



								</div>
							</div>			
						</div>
						<div class="section_left custom-section-left">

							<div class="col-md-8" style="margin:0px 0 10px 0;padding:0;">
								<div class="col-md-2" style="padding:0;width:85px;"><input class="btn btn-success" type="submit" name="submit" value="&nbsp;Submit&nbsp;" /></div>
								<div class="col-md-2" style="padding:0px;width:85px;"><a href="<?php /*echo $url_prefix;*/ ?>" class="btn btn-danger" type="submit" name="cancel" value="Cancel" />&nbsp;Cancel&nbsp;</a></div>
								<div class="col-md-2" style="padding:0;"><a href="<?php /*echo $url_prefix;*/ ?>manage_branding_expenditure" class="btn btn-primary" type="submit" name="submit" value="Manage" />&nbsp;Manage&nbsp;</a></div>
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