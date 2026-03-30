<?php
$url_prefix = $this->webspice->settings()->site_url_prefix;
$site_url = $this->webspice->settings()->site_url;
$domain_name = $this->webspice->settings()->domain_name;
$total_column = 13;
$report_name = 'Merchant Offer Information';

# don't edit the below area (csv)
if( $this->uri->segment(2)=='csv' ){
    $file_name = strtolower(str_replace(array('_',' '),'',$report_name)).'_'.date('Y_m_d_h_i').'.xls';
    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=".$file_name);
    header("Pragma: no-cache");
    header("Expires: 0");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $report_name; ?></title>

    <style type="text/css">
        #printArea { width:1024px; margin:auto; }
        body, table {font-family:tahoma; font-size:13px;}
        table td { padding:8px; }
    </style>

    <?php if( $this->uri->segment(2)=='print'): ?>
        <script type="text/javascript" src="<?php echo $url_prefix; ?>global/js/jquery-1.8.0.min.js"></script>

        <!-- Bootstrap -->
        <link rel="stylesheet" href="<?php echo $url_prefix; ?>global/bootstrap_3_2/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo $url_prefix; ?>global/bootstrap_3_2/css/bootstrap-theme.min.css">
        <script src="<?php echo $url_prefix; ?>global/bootstrap_3_2/js/bootstrap.min.js"></script>

        <!-- print plugin -->
        <script src="<?php echo $url_prefix; ?>global/js/jquery.jqprint.js"></script>

        <script type="text/javascript">
            $(document).ready(function(){
                $('#printArea').jqprint();
                $('#print_icon').click(function(){
                    $('#printArea').jqprint();
                });
            });
        </script>
    <?php endif; ?>
</head>

<body>
<!--<a id="print_icon" href="#">Print</a>-->

<div id="printArea">
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" colspan="<?php echo $total_column; ?>">
                <div style="font-size:150%;"><?php echo $domain_name; ?></div>
            </td>
        </tr>
    </table>

    <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr style="border-top:1px solid #ccc;">
            <td colspan="<?php echo $total_column; ?>" align="center" style="font-size:17px; font-weight:bold; color:red; text-align:center; padding:0px;"><?php echo $report_name; ?></td>
        </tr>
        <tr>
            <td colspan="<?php echo $total_column; ?>" align="center" style="text-align:center; padding:0px;">Report Date: <?php echo date("d F, Y"); ?>&nbsp;|&nbsp;<?php echo $filter_by; ?></td>
        </tr>
        <tr><td>&nbsp;</td></tr>
    </table>

    <table class="table" width="100%" border="1" cellpadding="0" cellspacing="0">
        <tr>
            <th>S.L</th>
            <th style="min-width:120px">Offer Name</th>
            <th>Merchant Name</th>
            <th style="min-width:120px">Offer Start</th>
            <th style="min-width:120px">Offer End</th>
            <th style="min-width:140px">Offer Details</th>
            <th style="min-width:140px">Share of City Bank</th>
            <th style="min-width:140px">Share of Merchant</th>
            <th>Created By</th>
            <th style="min-width:120px">Created Date</th>
            <th>Updated By</th>
            <th style="min-width:120px">Updated Date</th>
            <th>Status</th>
        </tr>
        <?php $i=1; foreach($get_record as $k=>$v): ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $v->OFFER_NAME; ?></td>
            <td>
                <?php
                    echo $merchant = $this->db->query("SELECT MERCHANT_NAME FROM TBL_MERCHANT WHERE MERCHANT_ID=".$v->MERCHANT_ID)->row()->MERCHANT_NAME;

                    // echo "<pre>";
                    // print_r($merchant);
                ?>
            </td>
            <td><?php echo date("Y-m-d", strtotime($v->OFFER_START)) ?></td>
            <td><?php echo date("Y-m-d", strtotime($v->OFFER_END)) ?></td>
            <td><?php echo $v->OFFER_DETAILS; ?></td>
            <td><?php echo $v->SHARE_OF_BANK; ?></td>
            <td><?php echo $v->SHARE_OF_MERCHANT; ?></td>
            <td>
                <?php
                    $user_name = $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->CREATED_BY)->row();
                    echo $user_name->USER_NAME;
                ?>
            </td>
            <td><?php echo date('Y-m-d', strtotime($v->CREATED_DATE)); ?></td>
            <td>
                <?php
                    if(isset($v->UPDATED_BY)) {
                        $user_name = $this->db->query("SELECT USER_NAME FROM TBL_USER WHERE USER_ID=".$v->UPDATED_BY)->row();
                        echo $user_name->USER_NAME;
                    }
                ?>
            </td>
            <td><?php echo date('Y-m-d', strtotime($v->CREATED_DATE)); ?></td>
            <td>
                <?php echo $this->webspice->static_status($v->STATUS); ?>
            </td>
        </tr>
        <?php $i++; endforeach; ?>
    </table>
</div>
</body>
</html>