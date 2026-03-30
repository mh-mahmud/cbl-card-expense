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
			<div class="page_caption">Manage Branding Head</div>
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
							<th>SL</th>
							<th style="min-width:120px">Branding Head Name</th>
							<th style="min-width:120px">Cost Center 1</th>
							<th>Percentage(%)</th>
							<th style="min-width:120px">Cost Center 2</th>
							<th>Percentage(%)</th>
							<th>Created By</th>
							<th>Created Date</th>
							<th>Updated By</th>
							<th>Updated Date</th>
							<th></th>
						</tr>
						<?php //$i=1; foreach($get_record as $k=>$v): ?>
						<tr>
							<td>1</td>
							<td>Bill Board</td>
							<td>Branch</td>
							<td>30</td>
							<td>Card Personalization</td>
							<td>70</td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td>
							<button type="button" class="btn btn-danger">Edit</button>
							</td>
						</tr>
						<tr>
							<td>1</td>
							<td>SMS</td>
							<td>Branch</td>
							<td>25</td>
							<td>Card Personalization</td>
							<td>75</td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td>
							<button type="button" class="btn btn-danger">Edit</button>
							</td>
						</tr>
						<tr>
							<td>1</td>
							<td>Airport bill Board</td>
							<td>Branch</td>
							<td>50</td>
							<td>Airport Lounge</td>
							<td>50</td>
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