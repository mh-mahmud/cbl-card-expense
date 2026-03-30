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
			<div class="page_caption">Details Airpot Lounge Expense Report</div>
			<div class="page_body table-responsive">
				<!--filter section-->
				<form id="frm_filter" method="post" action="" data-parsley-validate>
					<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
					
					<table style="width:auto;">
						<tr>
							<td><b>Lounge Type</b></td>
						</tr>
	                    <tr>
	                        
	                        <td>
								<?php
									$cost_center = $this->db->query("SELECT * FROM COST_CENTER WHERE COST_CENTER_NAME LIKE '%Airport Lounge%'")->row();
									$cost_center = $cost_center->COST_CENTER_ID;
									// dd($cost_center);
									$head = $this->db->query("SELECT * FROM TBL_HEAD WHERE COST_CENTER_ID='".$cost_center."' AND STATUS = 7")->result();
									// dd($head);
								?>
								<select name="HEAD_ID" class="form-control input_xl" required>
									<option value="">---Select One---</option>
									<?php foreach($head as $v) : ?>
										<option value="<?php echo $v->HEAD_ID ?>" <?php //echo ($edit['LOUNGE_TYPE'] == $v->HEAD_ID) ? "selected" : "" ?>><?php echo $v->HEAD_TITLE; ?></option>
									<?php endforeach; ?>
									<option value="0">Both</option>
								</select>
	                        </td>
	                    </tr>
						<tr>
							<td colspan="10">
								<input type="submit" name="filter" class="btn_gray btn btn-danger" value="Filter Data" />
								<a class="btn_gray btn btn-danger" href="<?php echo $url_prefix; ?>details_airport_lounge_expense">Refresh</a>
								<a class="btn_gray btn btn-danger" href="<?php echo $url_prefix; ?>details_airport_lounge_expense/print" target="_blank">Print</a>
								<a class="btn_gray btn btn-danger" href="<?php echo $url_prefix; ?>details_airport_lounge_expense/csv" target="_blank">Export</a>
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
							<th>In Time</th>
							<th style="min-width:120px">Name</th>
							<th style="min-width:120px">Card Category</th>
							<th style="min-width:90px">Card Type</th>
							<th>Client ID</th>
							<th>Card Number</th>
							<th style="min-width:120px">Flight Info</th>
							<th style="min-width:120px">Number Of Adult Guest</th>
							<th style="min-width:120px">Number Of under 12 Age</th>
							<th style="min-width:120px">Total Guest</th>
							<th style="min-width:120px">CM</th>
							<th style="min-width:120px">Complemantary Adult Guest</th>
							<th style="min-width:120px">Complemantary Child Guest</th>
							<th style="min-width:120px">Guest on Payment Adult</th>
							<th style="min-width:120px">Guest on Payment Child</th>
							<!-- <th style="min-width:120px">Product Name</th> -->
							<th style="min-width:100px">Total Product Bill</th>
							<th style="min-width:100px">Total Bill</th>
							<th style="min-width:120px">Remarks</th>
							<th style="min-width:100px">Created By</th>
							<th style="min-width:110px">Created Date</th>
						</tr>
						<?php
							$i=1;
							$no_of_adult = array();
							$no_of_under_12 = array();
							$total_guest = array();
							$cm = array();
							$complemantary_adult = array();
							$complemantary_child = array();
							$guest_on_payment_adult = array();
							$guest_on_payment_child = array();
							$total_product_bill = array();
							$all_total = array();

							foreach($get_record as $k=>$v):
								$no_of_adult[] = $v->NUMBER_OF_ADULT_GUEST;
								$no_of_under_12[] = $v->NUMBER_OF_UNDER_TWELVE;
								$total_guest[] = $v->NUMBER_OF_ADULT_GUEST + $v->NUMBER_OF_UNDER_TWELVE;
								$cm[] += 1;
								$complemantary_adult[] = $v->COMPLEMENTARY_ADULT_GUEST_NO;
								$complemantary_child[] = $v->COMPLEMENTARY_CHILD_GUEST_NO;
								$guest_on_payment_adult[] = $v->GUEST_ON_PAYMENT_ADULT;
								$guest_on_payment_child[] = $v->GUEST_ON_PAYMENT_CHILD;

								// product bill
								$p = explode("|", $v->PRICE_LIST);
								$tp = array_sum($p);
								$total_product_bill[] = $tp;
								$bill = ($tp+$v->GUEST_ON_PAYMENT_ADULT+$v->GUEST_ON_PAYMENT_CHILD);
								$all_total[] = $bill;
						?>
						<tr>
							<td><?php echo $i; ?></td>
							<td><?php echo date('Y-m-d', strtotime($v->IN_TIME)) ?></td>
							<td><?php echo $v->CLIENT_NAME; ?></td>
							<td><?php echo $v->CARD_CATEGORY; ?></td>
							<td><?php echo $v->CARD_TYPE; ?></td>
							<td><?php echo $v->CLIENT_ID; ?></td>
							<td><?php echo $v->CARD_NO; ?></td>
							<td>
								<?php
								$flight_name=$this->db->query("SELECT FLIGHT_NAME FROM TBL_FLIGHT_INFO WHERE FLIGHT_ID=".$v->FLIGHT_ID)->row();
								echo $flight_name->FLIGHT_NAME;
								?>
							</td>
							<td><?php echo $v->NUMBER_OF_ADULT_GUEST; ?></td>
							<td><?php echo $v->NUMBER_OF_UNDER_TWELVE; ?></td>
							<td><?php echo $v->NUMBER_OF_UNDER_TWELVE+$v->NUMBER_OF_ADULT_GUEST; ?></td>
							<td><?php echo "1"; ?></td>
							<td><?php echo $v->COMPLEMENTARY_ADULT_GUEST_NO; ?></td>
							<td><?php echo $v->COMPLEMENTARY_CHILD_GUEST_NO; ?></td>
							<td><?php echo $v->GUEST_ON_PAYMENT_ADULT; ?></td>
							<td><?php echo $v->GUEST_ON_PAYMENT_CHILD; ?></td>
							<!-- <td>
								<?php
									// if( $v->PRODUCT_LIST ) {
									// 	$products = explode("|", $v->PRODUCT_LIST);
									// 	$names = array();
									// 	for($i=0; $i<count($products); $i++) {
									// 		$p_sql = $this->db->query("SELECT PRODUCT_NAME FROM TBL_PRODUCT WHERE PRODUCT_ID=".$products[$i])->row();
									// 		$names[] = $p_sql->PRODUCT_NAME;
									// 	}
									// 	echo implode(", ", $names);
									// }
								?>
							</td> -->
							<td>
								<?php
									$p_name = explode("|", $v->PRICE_LIST);
									$total_product_price = array_sum($p_name);
									echo $total_product_price;
								?>
							</td>
							<td>
								<?php
									$total_bill = ($total_product_price+$v->GUEST_ON_PAYMENT_ADULT+$v->GUEST_ON_PAYMENT_CHILD);
									echo $total_bill;
								?>
							</td>
							<td><?php echo $v->REMARKS; ?></td>
							<td><?php echo $this->customcache->user_maker($v->CREATED_BY,'USER_NAME'); ?></td>
							<td><?php echo $this->webspice->formatted_date($v->CREATED_DATE); ?></td>
						</tr>
						<?php $i++; endforeach; ?>
						<tr>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td class="grid_total_value">Total</td>
							<td><b><?php echo array_sum($no_of_adult); ?></b></td>
							<td><b><?php echo array_sum($no_of_under_12); ?></b></td>
							<td><b><?php echo array_sum($total_guest) ?></b></td>
							<td><b><?php echo array_sum($cm); ?></b></td>
							<td><b><?php echo array_sum($complemantary_adult); ?></b></td>
							<td><b><?php echo array_sum($complemantary_child); ?></b></td>
							<td><b><?php echo array_sum($guest_on_payment_adult); ?></b></td>
							<td><b><?php echo array_sum($guest_on_payment_child); ?></b></td>
							<td><b><?php echo array_sum($total_product_bill); ?></b></td>
							<td><b><?php echo array_sum($all_total); ?></b></td>
						</tr>
					</table>
				</div>
				
				<div id="pagination"><?php echo $pager; ?><div class="float_clear_full">&nbsp;</div></div>
				
			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>