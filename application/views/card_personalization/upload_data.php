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
		
		<div id="page_manage_option" class="main_container page_identifier">
			<div class="page_caption">Upload Card Personalization Expenditure</div>
			<div class="page_body table-responsive">
			<br />

				<div class="row">
					<div class="col-md-12">

						<div class="col-md-2">
							Date: <label><?php echo date("Y-m-d"); ?></label>
						</div>

						<div class="col-md-4">
							<div class="col-md-5" style="padding-right:0;width:100px">
								<span style="font-size:14px">Select Head: </span>
							</div>
							<div class="col-md-7" style="padding-left:0;padding-bottom:0;margin:0">
								<?php
									$head_names = $this->db->query("SELECT HEAD_ID, HEAD_TITLE FROM TBL_HEAD WHERE HEAD_ID=".$head_id)->result();

								?>
									<select name="HEAD_ID" class="form-control" required disabled>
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
							<?php
								$head_data = $this->db->query("SELECT * FROM TBL_DISTRIBUTION WHERE HEAD_ID=".$head_id)->row();
								$head_type = $head_data->TYPE;
							?>
							<div class="col-md-9" style="padding:0;margin:0;width:75px;">
								<input type="text" class="form-control" readonly value="<?php echo $head_type; ?>" />
							</div>
						</div>

						<div class="col-md-4">
							<?php
								if( $head_type == 'na' ) {
									$amount = 0;
								}
								else {
									$amount_data = array();
									$head_amount = $this->db->query("SELECT * FROM TBL_DISTRIBUTION WHERE HEAD_ID='" . $head_id . "' AND TRIM(HEAD_MODE) IS NULL")->result();
									foreach( $head_amount as $_data ) {
										$amount_data[] = $_data->AMOUNT;
									}
									$amount = array_sum($amount_data);
								}
							?>
							<div class="col-md-3" style="padding:0;width:100px;">
								<span style="font-size:14px">Amount: </span>
							</div>
							<div class="col-md-9" style="padding:0;margin:0;width:130px">
								<input type="text" readonly class="form-control" value="<?php echo $amount ?>">
							</div>
						</div>

					</div>
				</div>
			<br>
			<br>
				<div class="custom_grid_table" style="overflow:scroll">
					<table class="table table-bordered table-striped new_table_sm">
						<tr>
							<th>S.L</th>
							<th style="min-width:120px">Date</th>
							<th style="min-width:120px">Client ID</th>
							<th style="min-width:80px">Card Number</th>
							<th style="min-width:140px">Client Name</th>
							<th style="min-width:140px">Card Type</th>
							<th style="min-width:140px">Branch Name</th>
							<th style="min-width:140px">Expense Head</th>
							<th style="min-width:140px">Sharing Head</th>
							<th style="min-width:120px">Amount</th>
						</tr>
						<?php
						// dd($get_record);
							$total_amount = array();
							$ids = array();
							$i=1;
							foreach($get_record as $k=>$v):
								$total_amount[] = $v->AMOUNT;
								$ids[] = $v->CARD_PERSONALIZATION_ID;
						?>
						<tr>
							<td><?php echo $i; ?></td>
							<td><?php echo date('Y-m-d', strtotime($v->CREATED_DATE)); ?></td>
							<td><?php echo $v->CLIENT_ID; ?></td>
							<td><?php echo $v->CARD_NUMBER; ?></td>
							<td><?php echo $v->CLIENT_NAME; ?></td>
							<td><?php echo $v->CARD_TYPE; ?></td>
							<td>
								<?php
									// change it later
									/*$branch = $this->db->query("SELECT HEAD_TITLE FROM TBL_HEAD WHERE HEAD_ID=".$v->BRANCH_ID)->row();
									echo $branch->HEAD_TITLE;*/
									echo $v->BRANCH_ID;
								?>
							</td>
							<td>
								<?php
									$card_name = $this->db->query("SELECT HEAD_TITLE FROM TBL_HEAD WHERE HEAD_ID=".$v->HEAD_ID)->row();
									echo $card_name->HEAD_TITLE;
								?>
							</td>
							<td>
								<?php
									if( $v->SHARE_ID ) {
										$card_name = $this->db->query("SELECT SHARE_CENTER_NAME FROM TBL_SHARE_CENTER WHERE SHARE_CENTER_ID=".$v->SHARE_ID)->row();
										echo $card_name->SHARE_CENTER_NAME;
									}
								?>
							</td>
							<td><?php echo $v->AMOUNT; ?></td>
						</tr>
						
						<?php $i++; endforeach; ?>
						<tr>
							
							<td colspan="7">Total Amount</td>
							<td colspan="8"><?php echo array_sum($total_amount); ?></td>
						</tr>
					</table>
				</div>

				<?php
					$all_id = implode("|", $ids);
					// dd($all_id);

					// additional data
					$card_data = array();
					$card_data[] = $trans_id;
					$card_data[] = $head_id;
					$card_data[] = array_sum($total_amount);
					$card_data = implode("|", $card_data);
					// dd($card_data);


				?>

				<div class="section_left">
						
						<div class="col-md-8" style="margin:0px 0 10px 0;padding:0;">
							<div class="col-md-5" style="padding:0px;width:95px;">
								<a href="<?php echo $url_prefix; ?>card_transections/approved/<?php echo $this->webspice->encrypt_decrypt($all_id, 'encrypt'); ?>/<?php echo $this->webspice->encrypt_decrypt($trans_id, 'encrypt'); ?>/<?php echo $this->webspice->encrypt_decrypt($card_data, 'encrypt'); ?>" class="btn btn-success" />Approved</a>
							</div>
							<div class="col-md-2" style="padding:0;">
								<a href="<?php echo $url_prefix; ?>card_transections/cancel/<?php echo $this->webspice->encrypt_decrypt($all_id, 'encrypt'); ?>/<?php echo $this->webspice->encrypt_decrypt($trans_id, 'encrypt'); ?>" class="btn btn-danger" />Cancel</a>
							</div>
						</div>
						
						
					</div>
				
				<div id="pagination"><?php //echo $pager; ?><div class="float_clear_full">&nbsp;</div></div>
				
			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>