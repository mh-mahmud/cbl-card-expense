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
			<div class="page_caption">Manage Branding</div>
			<div class="page_body table-responsive">
				<!--filter section-->
				<form id="frm_filter" method="post" action="" data-parsley-validate>
					<input type="hidden" name="<?php //echo $this->security->get_csrf_token_name(); ?>" value="<?php// echo $this->security->get_csrf_hash(); ?>">
					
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
								<a class="btn_gray" href="<?php// echo $url_prefix; ?>manage_option">Refresh</a>
								<a class="btn_gray" href="<?php //echo $url_prefix; ?>manage_option/print" target="_blank">Print</a>
								<a class="btn_gray" href="<?php// echo $url_prefix; ?>manage_option/csv" target="_blank">Export</a>
							</td>
						</tr>
					</table>
          
				</form>
				
				<br />
				<?php //if( !isset($filter_by) || !$filter_by ){$filter_by = 'All Data';} ?>
				<div class="breadcrumb">Filter By: <?php //echo $filter_by; ?></div>

				<div class="custom_grid_table" style="overflow:scroll">
					<table class="table table-bordered table-striped new_table_sm">
						<tr>
							<th>Date</th>
							<th style="min-width:120px">Branding Head Name</th>
							<th>Total Bill</th>
							<th style="min-width:80px">Cost Center 1</th>
							<th>Bill Amount</th>
							<th style="min-width:140px">Cost Center 2</th>
							<th>Bill Amount</th>
							<th>Entry By</th>
							<th>Created By</th>
							<th>Created Date</th>
							<th>Updated By</th>
							<th>Updated Date</th>
							<th></th>
						</tr>
						<?php //$i=1; foreach($get_record as $k=>$v): ?>
						<tr>
							<td>21/11/2015</td>
							<td>Bill Board</td>
							<td>300000</td>
							<td>Branch(30%)</td>
							<td>90000</td>
							<td>Card Personalization(70%)</td>
							<td>210000</td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td>
							<button type="button" class="btn btn-danger">Edit</button>
							</td>
						</tr>
						<?php //$i++; endforeach; ?>
					</table>
				</div>
				
				<div id="pagination"><?php //echo $pager; ?><div class="float_clear_full">&nbsp;</div></div>
				
			</div><!--end .page_body-->

		</div>
		
		<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>
	</div>
</body>
</html>