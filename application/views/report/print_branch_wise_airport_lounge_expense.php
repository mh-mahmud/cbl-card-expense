<?php
$url_prefix = $this->webspice->settings()->site_url_prefix;
$site_url = $this->webspice->settings()->site_url;
$domain_name = $this->webspice->settings()->domain_name;
$total_column = 20;
$report_name = 'Branch Wise Airpot Lounge Expense Report';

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
            <th>SL</th>
            <th>Date</th>
            <th>Branch Name</th>
            <th style="min-width:120px">Card Category</th>
            <th style="min-width:90px">Card Type</th>
            <th style="min-width:120px">Client Name</th>
            <th>Card Number</th>
            <th style="min-width:120px">Number Of Adult Guest</th>
            <th style="min-width:120px">Number Of under 12 Age</th>
            <th style="min-width:120px">Total Guest</th>
            <th style="min-width:120px">Complemantary Adult Guest</th>
            <th style="min-width:120px">Complemantary Child Guest</th>
            <th style="min-width:120px">Total Complemantary Guest</th>
            <th style="min-width:120px">On Payment Adult Guest</th>
            <th style="min-width:120px">On Payment Child Guest</th>
            <th style="min-width:120px">Guest On Payment Adult</th>
            <th style="min-width:120px">Guest On Payment Child</th>
            <!-- <th style="min-width:120px">Product Name</th> -->
            <th style="min-width:100px">Total Product Bill</th>
            <th style="min-width:100px">Total Bill</th>
            <th style="min-width:120px">Remarks</th>
        </tr>
        <?php
            $i=1;
            /*$no_of_adult = array();
            $no_of_under_12 = array();
            $total_guest = array();
            $cm = array();
            $complemantary_adult = array();
            $complemantary_child = array();
            $guest_on_payment_adult = array();
            $guest_on_payment_child = array();
            $total_product_bill = array();
            $all_total = array();*/

            foreach($get_record as $k=>$v):
                /*$no_of_adult[] = $v->NUMBER_OF_ADULT_GUEST;
                $no_of_under_12[] = $v->NUMBER_OF_UNDER_TWELVE;
                $total_guest[] = $v->NUMBER_OF_ADULT_GUEST + $v->NUMBER_OF_UNDER_TWELVE;
                $cm[] += 1;
                $complemantary_adult[] = $v->COMPLEMENTARY_ADULT_GUEST_NO;
                $complemantary_child[] = $v->COMPLEMENTARY_CHILD_GUEST_NO;
                $guest_on_payment_adult[] = $v->GUEST_ON_PAYMENT_ADULT;
                $guest_on_payment_child[] = $v->GUEST_ON_PAYMENT_CHILD;*/

                /*product bill*/
                /*$p = explode("|", $v->PRICE_LIST);
                $tp = array_sum($p);
                $total_product_bill[] = $tp;
                $bill = ($tp+$v->GUEST_ON_PAYMENT_ADULT+$v->GUEST_ON_PAYMENT_CHILD);
                $all_total[] = $bill;*/
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo date('Y-m-d', strtotime($v->CREATED_DATE)) ?></td>
            <td><?php echo $v->BRANCH_ID; ?></td>
            <td><?php echo $v->CARD_CATEGORY; ?></td>
            <td><?php echo $v->CARD_TYPE; ?></td>
            <td><?php echo $v->CLIENT_NAME; ?></td>
            <td><?php echo $v->CLIENT_ID; ?></td>
            <td><?php echo $v->CARD_NO; ?></td>
            <td><?php echo $v->NUMBER_OF_ADULT_GUEST; ?></td>
            <td><?php echo $v->NUMBER_OF_UNDER_TWELVE; ?></td>
            <td><?php echo $v->TOTAL_GUEST; ?></td>
            <td><?php echo $v->COMPLEMENTARY_ADULT_GUEST_NO; ?></td>
            <td><?php echo $v->COMPLEMENTARY_CHILD_GUEST_NO; ?></td>
            <td><?php echo $v->TOTAL_COMPLEMENTARY_GUEST; ?></td>

            <td><?php echo $v->ON_PAYMENT_ADULT_GUEST; ?></td>
            <td><?php echo $v->ON_PAYMENT_CHILD_GUEST; ?></td>


            <td><?php echo $v->GUEST_ON_PAYMENT_ADULT; ?></td>
            <td><?php echo $v->GUEST_ON_PAYMENT_CHILD; ?></td>
            <td><?php echo $v->PRODUCT_TOTAL; ?></td>
            <td><?php echo $v->REMARKS; ?></td>
        </tr>
        <?php $i++; endforeach; ?>
    </table>
</div>
</body>
</html>