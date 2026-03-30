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
			<div class="page_caption">Details Card Personalization Expenditure</div>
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
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_data">Refresh</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_data/print" target="_blank">Print</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_data/csv" target="_blank">Export</a>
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

				
				
				<div id="pagination"><?php echo $pager; ?><div class="float_clear_full">&nbsp;</div></div>
				
			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>