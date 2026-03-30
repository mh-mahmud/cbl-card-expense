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
		
		<div id="page_manage_share_center" class="main_container page_identifier">
			<div class="page_caption">Manage Share Center</div>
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
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_share_center">Refresh</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_share_center/print" target="_blank">Print</a>
								<a class="btn_gray" href="<?php echo $url_prefix; ?>manage_share_center/csv" target="_blank">Export</a>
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
							<th>ID</th>
							<th style="min-width:120px">Share Center Code</th>
							<th style="min-width:120px">Share Center Name</th>	
							<th>Created By</th>
							<th>Created Date</th>
							<th>Updated By</th>
							<th>Updated Date</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
						<?php /*dd($get_record);*/ $i=1; foreach($get_record as $k=>$v): ?>
						<tr>
							<td><?php echo $v->SHARE_CENTER_ID; ?></td>
							<td><?php echo $v->SHARE_CENTER_CODE; ?></td>
							<td><?php echo $v->SHARE_CENTER_NAME; ?></td>
							<td>
								<?php
									$user_name = $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->CREATED_BY)->row();
									echo $user_name->USER_NAME;
								?>
							</td>
							<td><?php echo date('Y-m-d', strtotime($v->CREATED_DATE)); ?></td>
							<td>
								<?php
									if($v->UPDATED_BY) {
										$user_name = $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->UPDATED_BY)->row();
										echo $user_name->USER_NAME;
									}
								?>
							</td>
							<td><?php echo (isset($v->UPDATED_DATE) ? date('Y-m-d', strtotime($v->UPDATED_DATE)) : ""); ?></td>
							<td>
								<?php echo $this->webspice->static_status($v->STATUS); ?>
							</td>
                            <td style="width:200px;" class="field_button">
                                <?php if( $this->webspice->permission_verify('manage_share_center',true) && $v->STATUS==-7 ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_share_center/edit/<?php echo $this->webspice->encrypt_decrypt($v->SHARE_CENTER_ID,'encrypt'); ?>" class="btn btn-danger">Edit</a>
                                <?php endif; ?>

                                <?php if( $this->webspice->permission_verify('manage_share_center',true) && $v->STATUS==7 ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_share_center/inactive/<?php echo $this->webspice->encrypt_decrypt($v->SHARE_CENTER_ID,'encrypt'); ?>" class="btn btn-primary">Inactive</a>
                                <?php endif; ?>

                                <?php if( $this->webspice->permission_verify('manage_share_center',true) && $v->STATUS==-7 ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_share_center/active/<?php echo $this->webspice->encrypt_decrypt($v->SHARE_CENTER_ID,'encrypt'); ?>" class="btn btn-warning">Active</a>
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