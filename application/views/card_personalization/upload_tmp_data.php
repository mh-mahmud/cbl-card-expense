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
		
		<div id="page_upload_data_card" class="main_container page_identifier">
			<div class="page_caption">Upload Card Personalization Expenditure</div>
			<div class="page_body table-responsive">
			<br />

				<form action="" method="post" enctype="multipart/form-data" data-parsley-validate>
					<div class="row">
						<div class="col-md-12">

						<input type="hidden" id="token" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="CARD_PERSONALIZATION_ID" value="<?php if( isset($edit['CARD_PERSONALIZATION_ID']) && $edit['CARD_PERSONALIZATION_ID'] ){echo $this->webspice->encrypt_decrypt($edit['CARD_PERSONALIZATION_ID'], 'encrypt');} ?>" />

							<div class="col-md-2">
								Date: <label><?php echo date("Y-m-d"); ?></label>
							</div>

							<div class="col-md-4">
								<div class="col-md-5" style="padding-right:0;width:100px">
									<span style="font-size:14px">Select Head: </span>
								</div>
								<div class="col-md-7" style="padding-left:0;padding-bottom:0;margin:0">
								<?php

									$cost_center = $this->db->query("SELECT COST_CENTER_ID FROM COST_CENTER WHERE COST_CENTER_NAME LIKE '%Card Personalization%'")->row();
									$cost_center_id = $cost_center->COST_CENTER_ID;
									$head_names = $this->db->query("SELECT a.HEAD_ID, a.HEAD_TITLE FROM TBL_HEAD a inner join tbl_distribution b on a.head_id=b.head_id  WHERE COST_CENTER_ID='".$cost_center_id."' group by a.HEAD_ID, a.HEAD_TITLE" )->result();
									// dd($head_names);

								?>
									<select name="HEAD_ID" class="btn_change form-control" required>
										<option value="">Select One</option>
										<?php foreach( $head_names as $name ) : ?>
											<option value="<?php echo $name->HEAD_ID; ?>"><?php echo$name->HEAD_TITLE; ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>

							<div class="col-md-2">
								<div class="col-md-3" style="padding:0;">
									<span style="font-size:14px">Type: </span>
								</div>
								<div class="col-md-9" style="padding:0;margin:0;width:100px;">
									<input type="text" id="type" class="form-control" readonly/>
								</div>
							</div>

							<div class="col-md-4">
								<div class="col-md-3" style="padding:0;width:100px;">
									<span style="font-size:14px">Total Amount: </span>
								</div>
								<div class="col-md-9" style="padding:0;margin:0;width:130px">
									<input type="text" id="total_amount"readonly class="form-control">
								</div>
							</div>

						</div>
					</div>
					<br>
					<br>

					<!-- upload html file -->
					<!-- <div class="left_section custom-section-left"> -->
					<div class="col-md-12">
						<div class="col-md-6"><!-- start left side -->

						<div class="panel panel-primary custom-panel" style="width:450px">
							<div class="panel-heading custom-heading">&nbsp;</div>
							<div class="panel-body custom-body">
								<table>
									<tbody>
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

						</div> <!-- end left div class=col-md-6 -->

						<div class="col-md-6"><!-- start right side -->

						<div class="panel panel-primary custom-panel" style="width:450px">
							<div class="panel-heading custom-heading">Download Formatted File</div>
							<div class="panel-body custom-body">
								<table>
									<tbody>
										<tr>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>
												<p><label class="label label-success">With Amount:</label></p>
												<a class="btn btn-primary btn-sm" href="<?php echo $url_prefix; ?>global/file_format/with_amount.csv">Download</a>
											</td>
											<td>
												<p><label class="label label-success">Without Amount:</label></p>
												<a class="btn btn-primary btn-sm" href="<?php echo $url_prefix; ?>global/file_format/without_amount.csv">Download</a>
											</td>

										</tr>
									</tbody>
								</table>
							</div>
						</div>

						</div> <!-- end right div class=col-md-6 -->

						<!-- </div> -->
						<!-- end upload html file -->

							<!-- <div class="section_left"> -->
						
									
						<div class="col-md-8" style="margin:0px 0 10px 0;padding:0;">
							
							<div class="col-md-2" style="padding:0;"><input class="btn btn-primary" type="submit" name="submit" value="&nbsp;Upload Data&nbsp;" /></div>
						</div>

						</div> <!-- end div class=col-md-12 -->
					<!-- </div> -->
				</form>
				

				
				<div class="float_clear_full">&nbsp;</div>



			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>

<script type="text/javascript">

$(".btn_change").on('change',function(){
	
	
	var head_value = $(this).val();
	var csrf_webspice_tkn = $("#token").val();
	$.ajax({
		type:'POST',
		url:'<?php echo $url_prefix; ?>card_test',
		data :{ head_id:head_value, csrf_webspice_tkn:csrf_webspice_tkn },
		success : function(data){
			var obj = JSON.parse(data);
						 console.log(obj.HEAD_ID);
						//$(price).val(obj.UNIT_COST);
						if(!obj.TYPE){
						$('#type').val("NA");
						}
						else{
						 $('#type').val(obj.TYPE);
						}
						$('#total_amount').val(obj.AMOUNT);
					}
				});
});

</script>