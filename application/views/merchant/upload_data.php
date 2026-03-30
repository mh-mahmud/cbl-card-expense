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
			<div class="page_caption">Upload Merchant Expenditure</div>
			<div class="page_body table-responsive">
			<br />

				<div class="row">
					<div class="col-md-12">

					<?php $merchant = $this->db->query("SELECT MERCHANT_NAME FROM TBL_MERCHANT WHERE MERCHANT_ID=".$merchant_id)->row();?>
					<h5>Merchant Name: <?php echo $merchant->MERCHANT_NAME ?></h5>
					<?php $offer_data = $this->db->query("SELECT OFFER_NAME FROM TBL_MERCHANT_OFFER WHERE OFFER_ID=".$offer_id)->row()->OFFER_NAME;?>
					<h5>Offer Name: <?php echo $offer_data ?></h5>

					</div>
				</div>
			<br>
			<br>
				<div class="custom_grid_table" style="overflow:scroll">
					<table class="table table-bordered table-striped new_table_sm">
						<tr>
							<th>SL</th>
							<th style="min-width:120px">Merchant Name</th>
							<th style="min-width:120px">Offer Name</th>
							<th style="min-width:140px">Card Holder Name</th>
							<th>Client ID</th>
							<th>Card Number</th>
							<th>Branch Id</th>
							<th>Amount</th>
							<th style="min-width:120px">Share of City Bank</th>
							<th style="min-width:120px">Share of Merchant</th>
							<th>Created By</th>
							<th>Created Date</th>
						</tr>
						<?php
							$ids=array();
							$i=1;
							foreach($get_record as $k=>$v):
								$ids[] = $v->MERCHANT_TRANS_ID;

						?>
						<tr>
							<td><?php echo $i; ?></td>
							<td>
								<?php
									$merchant = $this->db->query("SELECT MERCHANT_NAME FROM TBL_MERCHANT WHERE MERCHANT_ID=".$v->MERCHANT_ID)->row()->MERCHANT_NAME;
									echo $merchant;
								?>
							</td>
							<td>
								<?php
									$offer = $this->db->query("SELECT OFFER_NAME FROM TBL_MERCHANT_OFFER WHERE OFFER_ID=".$v->OFFER_ID)->row()->OFFER_NAME;
									echo $offer;
								?>
							</td>
							<td><?php echo $v->CARD_HOLDER_NAME ?></td>
							<td><?php echo $v->CLIENT_ID; ?></td>
							<td><?php echo $v->CARD_NO; ?></td>
							<td><?php echo $v->BRANCH_ID; ?></td>
							<td><?php echo $v->AMOUNT; ?></td>
							<td><?php echo $v->SHARE_OF_BANK; ?></td>
							<td><?php echo $v->SHARE_OF_MERCHANT; ?></td>
							<td><?php echo date('Y-m-d', strtotime($v->CREATED_DATE)); ?></td>
							<td>
								<?php
									$user= $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->CREATED_BY)->row()->USER_NAME;
									echo $user;
								?>
							</td>
						</tr>
						<?php $i++; endforeach; ?>
					</table>
				</div>

				<?php $all_id = implode("|", $ids); ?>

				<div class="section_left">
						
						<div class="col-md-8" style="margin:0px 0 10px 0;padding:0;">
							<div class="col-md-5" style="padding:0px;width:95px;">
								<a href="<?php echo $url_prefix; ?>manage_merchant_bill/approved/<?php echo $this->webspice->encrypt_decrypt($all_id, 'encrypt'); ?>" class="btn btn-success" />Approved</a>
							</div>
							<div class="col-md-2" style="padding:0;">
								<a href="<?php echo $url_prefix; ?>manage_merchant_bill/cancel/<?php echo $this->webspice->encrypt_decrypt($all_id, 'encrypt'); ?>" class="btn btn-danger" />Cancel</a>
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