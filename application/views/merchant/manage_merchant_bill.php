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
			<div class="page_caption">Manage Merchant bill Information</div>
			<div class="page_body table-responsive">
				<!--filter section-->
				<form id="frm_filter" method="post" action="" data-parsley-validate>
					<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
					
					<table style="width:auto;">
						<tr>
							<td>Keyword</td>
						</tr>
						<tr>
							<td>
	              				<input type="text" name="SearchKeyword" class="input_style input_full form-control input_x" />
							</td>
							<td>
							<select name="MERCHANT_ID" class="input_full input_style form-control input_x" >
							  <option value="">Select One</option>
							    <?php echo $this->customcache->get_merchant_option('option_mix'); ?>
							</select>
							</td>
						</tr>
						<tr>
							<td colspan="10">
								<input type="submit" name="filter" class="btn_gray" value="Filter Data" />
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_merchant_bill">Refresh</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_merchant_bill/print" target="_blank">Print</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_merchant_bill/csv" target="_blank">Export</a>
							</td>
						</tr>
					</table>
          
				</form>
				
				<br />
				<?php if( !isset($filter_by) || !$filter_by ){$filter_by = 'All Data';} ?>
				<!-- <div class="breadcrumb">Filter By: <?php //echo $filter_by; ?></div> -->
				<div class="breadcrumb">Filter By: <?php echo str_replace('Merchant Id','Merchant Name: ',$filter_by); ?></div>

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
						<?php $i=1; foreach($get_record as $k=>$v): ?>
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
							
							<td>
								<?php
									$user= $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->CREATED_BY)->row()->USER_NAME;
									echo $user;
								?>
							</td>
							<td><?php echo date('Y-m-d', strtotime($v->CREATED_DATE)); ?></td>
						</tr>
						<?php $i++; endforeach; ?>
					</table>
				</div>
				
				<div id="pagination"><?php //echo $pager; ?><div class="float_clear_full">&nbsp;</div></div>
				
			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>