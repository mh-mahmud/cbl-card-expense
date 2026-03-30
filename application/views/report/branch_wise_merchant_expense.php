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
			<div class="page_caption">Branch Wise Merchant Expense Report</div>
			<div class="page_body table-responsive">
				<!--filter section-->
				<form id="frm_filter" method="post" action="" data-parsley-validate>
					<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
					
					<table style="width:auto;">
						<tr>
							<td><b>Merchant Name</b></td>
							<td><b>Branch Name</b></td>
						</tr>
	                    <tr>
	                        
	                        <td>
								<select name="MERCHANT_ID" class="input_full input_style form-control input_x" >
								  <option value="">Select One</option>
								    <?php echo $this->customcache->get_merchant_option('option_mix'); ?>
								    <option  value="0">All Merchants</option>
								</select>
	                        </td>
	                        <td>
								<select name="BRANCH_ID" class="input_full input_style form-control input_x" >
								  <option value="">Select One</option>
								    <option  value="73">Mough Bazar Branch</option>
								</select>
	                        </td>
	                    </tr>
						<tr>
							<td colspan="10">
								<input type="submit" name="filter" class="btn_gray btn btn-danger" value="Filter Data" />
								<a class="btn_gray btn btn-danger" href="<?php echo $url_prefix; ?>branch_wise_merchant_expense">Refresh</a>
								<a class="btn_gray btn btn-danger" href="<?php echo $url_prefix; ?>branch_wise_merchant_expense/print" target="_blank">Print</a>
								<a class="btn_gray btn btn-danger" href="<?php echo $url_prefix; ?>branch_wise_merchant_expense/csv" target="_blank">Export</a>
							</td>
						</tr>
					</table>
          
				</form>
				
				<br />
				<?php if( !isset($filter_by) || !$filter_by ){$filter_by = 'All Data';} ?>
				<div class="breadcrumb">Filter By: <?php echo $filter_by; ?></div>

				<div class="custom_grid_table" style="overflow:scroll">
					<table class="table table-bordered table-striped new_table_sm">
						<tr>
							<th>SL</th>
							<th>Date</th>
							<th style="min-width:120px">Merchant Name</th>
							<th style="min-width:120px">Offer Name</th>
							<th style="min-width:140px">Card Holder Name</th>
							<th>Client ID</th>
							<th>Card Number</th>
							<th>Branch Id</th>
							<th>Amount</th>
							<th style="min-width:120px">Share of City Bank</th>
							<th style="min-width:120px">Share of Merchant</th>
							<!-- <th>Created By</th>
							<th>Created Date</th> -->
						</tr>
						<?php
							$i=1;
							// $no_of_adult = array();
							// $no_of_under_12 = array();
							// $total_guest = array();
							// $cm = array();
							// $complemantary_adult = array();
							// $complemantary_child = array();
							// $guest_on_payment_adult = array();
							// $guest_on_payment_child = array();
							// $total_product_bill = array();
							// $all_total = array();

							foreach($get_record as $k=>$v):
								// $no_of_adult[] = $v->NUMBER_OF_ADULT_GUEST;
								// $no_of_under_12[] = $v->NUMBER_OF_UNDER_TWELVE;
								// $total_guest[] = $v->NUMBER_OF_ADULT_GUEST + $v->NUMBER_OF_UNDER_TWELVE;
								// $cm[] += 1;
								// $complemantary_adult[] = $v->COMPLEMENTARY_ADULT_GUEST_NO;
								// $complemantary_child[] = $v->COMPLEMENTARY_CHILD_GUEST_NO;
								// $guest_on_payment_adult[] = $v->GUEST_ON_PAYMENT_ADULT;
								// $guest_on_payment_child[] = $v->GUEST_ON_PAYMENT_CHILD;

								// // product bill
								// $p = explode("|", $v->PRICE_LIST);
								// $tp = array_sum($p);
								// $total_product_bill[] = $tp;
								// $bill = ($tp+$v->GUEST_ON_PAYMENT_ADULT+$v->GUEST_ON_PAYMENT_CHILD);
								// $all_total[] = $bill;
						?>
						<tr>
							<td><?php echo $i; ?></td>
							<td><?php echo date('Y-m-d', strtotime($v->CREATED_DATE)); ?></td>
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
							
							<!-- <td>
								<?php
									// $user= $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->CREATED_BY)->row()->USER_NAME;
									// echo $user;
								?>
							</td> -->
							<!-- <td><?php //echo date('Y-m-d', strtotime($v->CREATED_DATE)); ?></td> -->
						</tr>
						<?php $i++; endforeach; ?>
						<!-- <tr>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td class="grid_total_value">Total</td>
							<td><b><?php //echo array_sum($no_of_adult); ?></b></td>
							<td><b><?php //echo array_sum($no_of_under_12); ?></b></td>
							<td><b><?php //echo array_sum($total_guest) ?></b></td>
							<td><b><?php //echo array_sum($cm); ?></b></td>
							<td><b><?php //echo array_sum($complemantary_adult); ?></b></td>
							<td><b><?php //echo array_sum($complemantary_child); ?></b></td>
							<td><b><?php //echo array_sum($guest_on_payment_adult); ?></b></td>
							<td><b><?php //echo array_sum($guest_on_payment_child); ?></b></td>
							<td><b><?php //echo array_sum($total_product_bill); ?></b></td>
							<td><b><?php //echo array_sum($all_total); ?></b></td>
						</tr> -->
					</table>
				</div>
				
				<div id="pagination"><?php echo $pager; ?><div class="float_clear_full">&nbsp;</div></div>
				
			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>