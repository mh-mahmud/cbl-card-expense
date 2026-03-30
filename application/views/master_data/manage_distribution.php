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
        
        <div id="page_manage_head" class="main_container page_identifier">
            <div class="page_caption">Manage Distribution</div>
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
                                <a class="btn_gray" href="<?php echo $url_prefix; ?>manage_distribution">Refresh</a>
                                <a class="btn_gray" href="<?php echo $url_prefix; ?>manage_distribution/print" target="_blank">Print</a>
                                <a class="btn_gray" href="<?php echo $url_prefix; ?>manage_distribution/csv" target="_blank">Export</a>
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
                            <th>Head Name</th>
                            <th>Type</th>
                            <th>Created By</th>
                            <th>Status</th>
                            <th style="min-width:250px">Action</th>
                        </tr>
                        <?php
                        $i=1;
                        // dd($get_record);
                        /*$head = array();
                        $unique_head = array();

                        foreach($get_record as $key=> $val) {
                            $head[] = $val->HEAD_ID;
                        }
                        $unique_head = array_unique($head);*/
                        // dd($unique_head);

                        foreach($get_record as $k=>$v):

                            

                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $v->HEAD_TITLE; ?></td>
                            <td><?php echo $v->TYPE; ?></td>
                            <td>
                                <?php
                                    $user = $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->CREATED_BY)->row()->USER_NAME;
                                    echo($user);
                                ?>
                            </td>
                            <td><?php echo $this->webspice->static_status($v->STATUS); ?></td>

                            <td style="width:200px;" class="field_button">
                                <?php //if( $this->webspice->permission_verify('manage_distribution',true) ): ?>
                                    <!-- <a href="<?php //echo $url_prefix; ?>manage_distribution/edit/<?php //echo $this->webspice->encrypt_decrypt($v->HEAD_ID,'encrypt'); ?>" class="btn btn-danger">Edit</a> -->
                                <?php //endif; ?>

                                <?php if( $this->webspice->permission_verify('manage_distribution',true) ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_distribution/details/<?php echo $this->webspice->encrypt_decrypt($v->HEAD_ID,'encrypt'); ?>" class="btn btn-success">Details</a>
                                <?php endif; ?>

                                <?php if( $this->webspice->permission_verify('manage_distribution',true) && $v->STATUS==7 ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_distribution/inactive/<?php echo $this->webspice->encrypt_decrypt($v->HEAD_ID,'encrypt'); ?>" class="btn btn-primary">Inactive</a>
                                <?php endif; ?>

                                <?php if( $this->webspice->permission_verify('manage_distribution',true) && $v->STATUS==-7 ): ?>
                                    <a href="<?php echo $url_prefix; ?>manage_distribution/active/<?php echo $this->webspice->encrypt_decrypt($v->HEAD_ID,'encrypt'); ?>" class="btn btn-warning">Active</a>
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