<!DOCTYPE html>
<html lang="en">
<head>
	<title><?php echo $this->webspice->settings()->domain_name; ?>: Option</title>
	<meta name="keywords" content="" />
	<meta name="description" content="" />
	
	<?php include(APPPATH."views/global.php"); ?>
</head>

<body>
	<div id="wrapper">
		<div><?php include(APPPATH."views/header.php"); ?></div>
		
		<div id="page_upload_merchant_bill" class="main_container page_identifier">
			<div class="page_caption">Upload Merchant Expenditure</div>
			<div class="page_body table-responsive">
			<br />

				<form action="" method="post" enctype="multipart/form-data" data-parsley-validate>
					<div class="row">
						<div class="col-md-12">

						<input type="hidden" id="token" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="MERCHANT_TRANS_ID" value="<?php if( isset($edit['MERCHANT_TRANS_ID']) && $edit['MERCHANT_TRANS_ID'] ){echo $this->webspice->encrypt_decrypt($edit['MERCHANT_TRANS_ID'], 'encrypt');} ?>" />

							

						</div>
					</div>
					<br>
					<br>

					<!-- upload html file -->
					<!-- <div class="left_section custom-section-left"> -->
						<div class="panel panel-primary custom-panel" style="width:450px">
							<div class="panel-heading custom-heading">&nbsp;</div>
							<div class="panel-body custom-body">
								<table>
									<tbody>
										<tr>
											<td >
												<div class="form_label custom-text-label">Merchant Name:</div>
												<div>
													<?php
														$cost = $this->db->query("SELECT * FROM TBL_MERCHANT WHERE STATUS = 7")->result();
													?>
													<select name="MERCHANT_ID" id="MERCHANT_ID"class="form-control input_xl" required>
														<option value="">---Select One---</option>
													<?php foreach($cost as $v) : ?>
														<option value="<?php echo $v->MERCHANT_ID ?>"><?php echo $v->MERCHANT_NAME; ?></option>
													<?php endforeach; ?>

													</select>
												</div>
											</td>
										</tr>
										<tr>
											<td >
												<div class="form_label custom-text-label">Offer Name:</div>
												<div>
													<?php
														$cost = $this->db->query("SELECT * FROM TBL_MERCHANT_OFFER WHERE STATUS = 7")->result();
													?>
													<select name="OFFER_ID" id="OFFER_ID"class="form-control input_xl" required>
														<!--<option value="">---Select One---</option>
													<?php foreach($cost as $v) : ?>
														<option value="<?php echo $v->OFFER_ID ?>"><?php echo $v->OFFER_NAME; ?></option>
													<?php endforeach; ?> -->

													</select>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Select File*</div>
												<div>
													<input type="file" class="form-control" id="UPLOAD_DATA_FILE" name="UPLOAD_DATA_FILE" required>
													<span class="fred"></span>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<!-- end upload html file -->

							<!-- <div class="section_left"> -->
									
						<div class="col-md-8" style="margin:0px 0 10px 0;padding:0;">
							
							<div class="col-md-2" style="padding:0;"><input class="btn btn-primary" type="submit" name="submit" value="&nbsp;Upload Data&nbsp;" /></div>
						</div>	
					<!-- </div> -->
				</form>
				
				
				<div class="float_clear_full">&nbsp;</div>
			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>