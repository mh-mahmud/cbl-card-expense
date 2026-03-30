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

				<form id="frm_distributor" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Head Information</legend></fieldset>

					<div class="stitle">* Mandatory Field</div>
					<div class="left_section custom-section-left">



					<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
					<input type="hidden" name="ID" value="<?php if( isset($edit['ID']) && $edit['ID'] ){echo $this->webspice->encrypt_decrypt($edit['ID'], 'encrypt');} ?>" />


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
													<select  class="form-control input_xl">
														<option value="">Select One</option>
														<option value="card">Expence</option>
														<option value="airport">Income</option>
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
											<div>
												<div>
													<select  class="form-control input_xl">
														<option value="">Select One</option>
														<option value="card">card(00100798)</option>
														<option value="airport">airport(00100200)</option>
														<option value="merchant">merchant(123454321)</option>
													</select>
												</div>
											</div>
										</div>
									</td>
								</tr>
								<tr>
									<td >
										<div class="form_label custom-text-label">Head Name:</div>
										<div>
											<input type="text" class="form-control" class="input_l" id="Head_Name" name="Head_Name" value="<?php //echo set_value('Head_Name',$edit['Head_Name']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
											<span class="fred"><?php echo form_error('Head_Name'); ?></span>
										</div>
									</td>
								</tr>
								<tr>
									<td >
										<div class="form_label custom-text-label">Type:</div>
										<div>
											<select id="dropdown_type" class="form-control input_l">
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
											<input type="text" class="form-control" id="amount" name="amount" value="<?php //echo set_value('amount',$edit['AMOUNT']); ?>" maxlength="15" data-parsley-type="digits" required />
											<span class="fred"><?php echo form_error('amount'); ?></span>
										</div>
									</td>
								</tr>


								<tr class="section_variable_main_panel" style="display:none;">
									<td>
										<div class="form_label custom-text-label">Sub Head:</div>
										<div>
											<input type="text" class="txt_sub_head form-control" id="" name="sub_head[]" value="<?php /*echo set_value('sub_head_1',$edit['SUB_HEAD_1']);*/ ?>" maxlength="100" />
											<span class="fred"><?php echo form_error('sub_head_1'); ?></span>
										</div>
									</td>
									<td>
										<div class="form_label custom-text-label" style="margin-left: 15px;">Amount:</div>
										<div>
											<input type="text" class="txt_value form-control input_s" style="margin-left: 15px;" id="" name="sub_head_value[]" value="<?php /*echo set_value('sub_head_amount_1',$edit['SUB_HEAD_AMOUNT_1']);*/ ?>" maxlength="15" data-parsley-type="digits" />
											<span class="fred"><?php echo form_error('sub_head_amount_1'); ?></span>
										</div>
									</td>
								</tr>

								<tr class="section_variable1111" style="display:none;">
									<td>
										<div class="form_label custom-text-label">Sub Head (2):</div>
										<div>
											<input type="text" class="form-control" id="sub_head_2" name="sub_head_2" value="<?php /*echo set_value('sub_head_2',$edit['SUB_HEAD_2']);*/ ?>" maxlength="100" />
											<span class="fred"><?php echo form_error('sub_head_2'); ?></span>
										</div>
									</td>
									
									<td>
										<div class="form_label custom-text-label" style="margin-left: 15px;">Amount:</div>
										<div>
											<input type="text" class="form-control input_s" style="margin-left: 15px;" id="sub_head_amount_2" name="sub_head_amount_2" value="<?php /*echo set_value('sub_head_amount_2',$edit['SUB_HEAD_AMOUNT_2']);*/ ?>" maxlength="15" data-parsley-type="digits" />
											<span class="fred"><?php echo form_error('Amount'); ?></span>
										</div>
									</td>
								</tr>

								<tr class="add_one1111" style="display:none;" id="box" >
									<td>
										<div class="form_label custom-text-label">Sub Head (3):</div>
										<div>
											<input type="text" class="form-control" id="sub_head_3" name="sub_head_3" value="<?php /*echo set_value('sub_head_3',$edit['SUB_HEAD_3']);*/ ?>" maxlength="100" />
											<span class="fred"><?php /*echo form_error('sub_head_2');*/ ?></span>
										</div>
									</td>
									<td>
										<div class="form_label custom-text-label" style="margin-left: 15px;">Amount:</div>
										<div>
											<input type="text" class="form-control input_s" style="margin-left: 15px;" id="sub_head_amount_3" name="sub_head_amount_3" value="<?php /*echo set_value('sub_head_amount_3',$edit['SUB_HEAD_AMOUNT_3']);*/ ?>" maxlength="15" data-parsley-type="digits" />
											<span class="fred"><?php /*echo form_error('sub_head_amount_1');*/ ?></span>
										</div>
									</td>
								</tr>

								<tr class="section_variable_btn" style="display:none;">
									<td>
										<input type="button" value="Add More" class="btn btn-danger" id="button"/>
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
								<tr>
									<td >
										<div class="form_label custom-text-label"><br>Share of Cost Center (%):</div>
										<div>
											<div>
												<div>
													<select  class="form-control input_l">
														<option value="">Select One</option>
														<option value="card">card(00100798)</option>
														<option value="airport">airport(00100200)</option>
														<option value="merchant">merchant(123454321)</option>
													</select>
												</div>
											</div>
										</div>
										<td >
											<div>Percentage</div>
											<input type="text" class="form-control input_s" id="Head_Name" name="Head_Name" value="<?php //echo set_value('Head_Name',$edit['Head_Name']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
											<span class="fred"><?php /*echo form_error('Head_Name');*/ ?></span>
										</td>

									</td>

								</tr>
								<tr id="add_another">
									<td >
										<div class="form_label custom-text-label">Share of Cost Center (%):</div>
										<div>
											<div>
												<div>
													<select  class="form-control input_l">
														<option value="">Select One</option>
														<option value="card">card(00100798)</option>
														<option value="airport">airport(00100200)</option>
														<option value="merchant">merchant(123454321)</option>
													</select>
												</div>
											</div>
										</div> 
												<!-- <div class="form_label custom-text-label"> Card 
												Personalization(%):</div> -->
											</td>	
											<td>
												<div>Percentage</div>
												<div>
													<input type="text" class="form-control input_s" id="Head_Name" name="Head_Name" value="<?php //echo set_value('Head_Name',$edit['Head_Name']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50"  required />
													<span class="fred"><?php /*echo form_error('Head_Name');*/ ?></span>
												</div> 
											</td>
											
										</tr>

										<tr >
											<td><br>
												<input type="button" value="Add More" class="btn btn-danger" id="button_another"/>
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