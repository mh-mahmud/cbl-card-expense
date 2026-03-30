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
			<div class="page_caption">Create Merchant Offer</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter Merchant Offer Information</legend></fieldset>
				
					<div class="stitle">* Mandatory Field</div>
				<div class="left_section custom-section">

					
					
						<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="OFFER_ID" value="<?php if( isset($edit['OFFER_ID']) && $edit['OFFER_ID'] ){echo $this->webspice->encrypt_decrypt($edit['OFFER_ID'], 'encrypt');} ?>" />
		            
						
							<div class="panel panel-primary custom-panel">
								<div class="panel-heading custom-heading">&nbsp;</div>
								<div class="panel-body custom-body">
									<table>
										<tr>
											<td >
												<div class="form_label custom-text-label">Merchant Name:</div>
												<div>
													<?php
														$m = $this->db->query("SELECT * FROM TBL_MERCHANT WHERE STATUS = 7")->result();
													?>
													<select name="MERCHANT_ID" class="form-control input_xl" required>
														<option value="">---Select One---</option>
													<?php foreach($m as $v) : ?>
														<option <?php echo ($edit['MERCHANT_ID'] == $v->MERCHANT_ID) ? "selected" : "" ?> value="<?php echo $v->MERCHANT_ID ?>"><?php echo $v->MERCHANT_NAME; ?></option>
													<?php endforeach; ?>

													</select>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Offer Start*</div>
												<div>
													<input type="text"  class="date_picker form-control" id="OFFER_START" name="OFFER_START" value="<?php echo set_value('OFFER_START',$edit['OFFER_START']); ?>"  required />
													<span class="fred"><?php echo form_error('OFFER_START'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Offer End*</div>
												<div>
													<input type="text"  class="date_picker form-control" id="OFFER_END" name="OFFER_END" value="<?php echo set_value('OFFER_END',$edit['OFFER_END']); ?>"  required />
													<span class="fred"><?php echo form_error('OFFER_END'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Offer Name*</div>
												<div>
													<input type="text" class="form-control" id="OFFER_NAME" name="OFFER_NAME" value="<?php echo set_value('OFFER_NAME',$edit['OFFER_NAME']); ?>" maxlength="101" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-minlength="5" data-parsley-maxlength="100"  required />
													<span class="fred"><?php echo form_error('OFFER_NAME'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Offer Details*</div>
												<div>
													<textarea class="form-control" rows="10" cols="50" id="OFFER_DETAILS" name="OFFER_DETAILS" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-minlength="10" data-parsley-maxlength="500"  required /><?php echo set_value('OFFER_DETAILS',$edit['OFFER_DETAILS']); ?></textarea>
													<span class="fred"><?php echo form_error('OFFER_DETAILS'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Share of City Bank* <span class="sm_title">[ share in percent (%) ]</span></div>
												<div>
													<input type="text" class="form-control" id="SHARE_OF_BANK" name="SHARE_OF_BANK" value="<?php echo set_value('SHARE_OF_BANK',$edit['SHARE_OF_BANK']); ?>" maxlength="5" data-parsley-validation-threshold="0" data-parsley-type="number" data-parsley-trigger="keyup" data-parsley-maxlength="4"  required />
													<span class="fred"><?php echo form_error('SHARE_OF_BANK'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Share of Merchant* <span class="sm_title">[ share in percent (%) ]</span></div>
												<div>
													<input type="text" class="form-control" id="SHARE_OF_MERCHANT" name="SHARE_OF_MERCHANT" value="<?php echo set_value('SHARE_OF_MERCHANT',$edit['SHARE_OF_MERCHANT']); ?>" maxlength="5" data-parsley-validation-threshold="0"data-parsley-type="number" data-parsley-trigger="keyup" data-parsley-maxlength="4"  required />
													<span class="fred"><?php echo form_error('SHARE_OF_MERCHANT'); ?></span>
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
							<div class="col-md-2" style="padding:0;"><a href="<?php echo $url_prefix; ?>manage_merchant_offer" class="btn btn-primary" type="submit" name="submit" value="Manage" />&nbsp;Manage&nbsp;</a></div>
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