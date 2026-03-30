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
			<div class="page_caption">Manage Merchant</div>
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
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_merchant">Refresh</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_merchant/print" target="_blank">Print</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_merchant/csv" target="_blank">Export</a>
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
							<th>Merchant Name</th>
							<th style="min-width:120px">Account No</th>
							<th style="min-width:80px">Phone</th>
							<th style="min-width:140px">Email</th>
							<th style="min-width:140px">Address</th>
							<th>Created By</th>
							<th>Created Date</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
						<?php $i=1; foreach($get_record as $k=>$v): ?>
						<tr>
							<td><?php echo $i; ?></td>
							<td><?php echo $v->MERCHANT_NAME; ?></td>
							<td><?php echo $v->ACCOUNT_NO; ?></td>
							<td><?php echo $v->PHONE; ?></td>
							<td><?php echo $v->EMAIL; ?></td>
							<td><?php echo $v->ADDRESS; ?></td>
							<td>
								<?php
									$user_name = $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->CREATED_BY)->row();
									echo $user_name->USER_NAME;
								?>
							</td>
							<td><?php echo date('Y-m-d', strtotime($v->CREATED_DATE)); ?></td>
							<td>
								<?php echo $this->webspice->static_status($v->STATUS); ?>
							</td>
                            <td style="width:200px;" class="field_button">
                                <?php if( $this->webspice->permission_verify('manage_merchant',true) ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_merchant/edit/<?php echo $this->webspice->encrypt_decrypt($v->MERCHANT_ID,'encrypt'); ?>" class="btn btn-danger">Edit</a>
                                <?php endif; ?>

                                <?php if( $this->webspice->permission_verify('manage_merchant',true) && $v->STATUS==7 ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_merchant/inactive/<?php echo $this->webspice->encrypt_decrypt($v->MERCHANT_ID,'encrypt'); ?>" class="btn btn-primary">Inactive</a>
                                <?php endif; ?>

                                <?php if( $this->webspice->permission_verify('manage_merchant',true) && $v->STATUS==-7 ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_merchant/active/<?php echo $this->webspice->encrypt_decrypt($v->MERCHANT_ID,'encrypt'); ?>" class="btn btn-warning">Active</a>
                                <?php endif; ?>
                             
                            </td>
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