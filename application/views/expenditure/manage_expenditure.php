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
		
		<div id="page_manage_Cost_center" class="main_container page_identifier">
			<div class="page_caption">Manage General Expenditure</div>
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
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_expenditure">Refresh</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_expenditure/print" target="_blank">Print</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_expenditure/csv" target="_blank">Export</a>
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
							<th style="min-width:120px">Head Name</th>
							<th style="min-width:120px">Amount</th>
							<th style="min-width:120px">Remarks</th>
							<th>Created By</th>
							<th>Created Date</th>
							<th>Action</th>
						</tr>
						<?php foreach($get_record as $k=>$v): ?>
						<tr>
							<td><?php echo $v->TRANSACTION_ID; ?></td>
							<td>
								<?php
									if( $v->HEAD_ID ) {
										$head_name = $this->db->query("SELECT HEAD_TITLE FROM TBL_HEAD WHERE HEAD_ID=".$v->HEAD_ID)->row();
										echo $head_name->HEAD_TITLE;
									}
									else {
										echo "";
									}
								?>
							</td>
							<td><?php echo $v->AMOUNT; ?></td>
							<td><?php echo $v->REMARKS; ?></td>
							<td>
								<?php
									if( $v->CREATED_BY ) {
										$user = $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->CREATED_BY)->row();
										echo $user->USER_NAME;
									}
									else {
										echo "";
									}
								?>
							</td>
							<td><?php echo date( 'Y-m-d', strtotime($v->CREATED_DATE) ); ?></td>

							<td>
                                    <a href="<?php echo $url_prefix; ?>manage_expenditure/view_distribution/<?php echo $this->webspice->encrypt_decrypt($v->TRANSACTION_ID,'encrypt'); ?>" class="btn btn-primary">View Distribution</a>
							</td>

						</tr>
					
						<?php endforeach; ?>
					</table>
				</div>
				
				<div id="pagination"><?php //echo $pager; ?><div class="float_clear_full">&nbsp;</div></div>
				
			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>