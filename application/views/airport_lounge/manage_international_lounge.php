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
			<div class="page_caption">Manage International Lounge</div>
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
	              <input type="text" name="SearchKeyword" class="input_style input_full" />
							</td>
						</tr>
						<tr>
							<td colspan="10">
								<input type="submit" name="filter" class="btn_gray" value="Filter Data" />
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_international_lounge">Refresh</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_international_lounge/print" target="_blank">Print</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_international_lounge/csv" target="_blank">Export</a>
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
							<!-- <th>Status</th> -->
							<th style="min-width:120px">Action</th>
						</tr>
						<?php $i=1; foreach($get_record as $k=>$v): ?>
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
									//}
								?>
							</td>
 -->							<td>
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
							<td>
                                <?php if( $this->webspice->permission_verify('manage_international_lounge',true) ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_international_lounge/view_details/<?php echo $this->webspice->encrypt_decrypt($v->LOUNGE_ID,'encrypt'); ?>" class="btn btn-primary">View Details</a>
                                <?php endif; ?>
							</td>
						</tr>
						<?php $i++; endforeach; ?>
					</table>
				</div>
				
				<div id="pagination"><?php echo $pager; ?><div class="float_clear_full">&nbsp;</div></div>
				
			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>