<?php
$url_prefix = $this->webspice->settings()->site_url_prefix;
$site_url = $this->webspice->settings()->site_url;
$domain_name = $this->webspice->settings()->domain_name;
$total_column = 7;
$report_name = 'Domestic Lounge Details Information';

# don't edit the below area (csv)
if( $this->uri->segment(2)=='csv_details' ){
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

    <?php if( $this->uri->segment(2)=='print_details'): ?>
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
                <td colspan="<?php echo $total_column; ?>" align="center" style="text-align:center; padding:0px;">Report Date: <?php echo date("d F, Y"); ?></td>
            </tr>
            <tr><td>&nbsp;</td></tr>
        </table>
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="panel panel-info">
                    <div class="panel-heading text-center lead">Course Information</div>
                    <div class="panel-body">
                            <table class="information_table">
                                <tr>
                                    <td style="width:200px">In Time</td>
                                    <td style="width:17px"> :&nbsp; </td>
                                    <td><?php echo date('d-m-Y', strtotime($lounge->IN_TIME)); ?></td>  
                                </tr>
                                <tr>
                                    <td>Name</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->CLIENT_NAME; ?></td>    
                                </tr>
                                <tr>
                                    <td>Card Category</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->CARD_CATEGORY; ?></td>  
                                </tr>
                                <tr>
                                    <td>Card Type</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->CARD_TYPE; ?></td>  
                                </tr>
                                <tr>
                                    <td>Client ID</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->CLIENT_ID; ?></td>  
                                </tr>
                                <tr>
                                    <td>Card Number</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->CARD_NO; ?></td>    
                                </tr>
                                <tr>
                                    <td>Flight Info</td>
                                    <td> :&nbsp; </td>
                                    <td>
                                        <?php
                                        $flight_name=$this->db->query("SELECT FLIGHT_NAME FROM TBL_FLIGHT_INFO WHERE FLIGHT_ID=".$lounge->FLIGHT_ID)->row();
                                        echo $flight_name->FLIGHT_NAME;
                                        ?>
                                    </td>   
                                </tr>
                                <tr>
                                    <td>Number Of Adult Guest</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->NUMBER_OF_ADULT_GUEST; ?></td>  
                                </tr>
                                <tr>
                                    <td>Number Of under 12 Age</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->NUMBER_OF_UNDER_TWELVE; ?></td> 
                                </tr>
                                <tr>
                                    <td>Total Guest</td>
                                    <td> :&nbsp; </td>
                                    <td>
                                        <?php echo ($lounge->NUMBER_OF_UNDER_TWELVE+$lounge->NUMBER_OF_ADULT_GUEST); ?>
                                    </td>   
                                </tr>
                                <tr>
                                    <td>Complementary Adult Guest</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->COMPLEMENTARY_ADULT_GUEST_NO; ?></td>   
                                </tr>
                                <tr>
                                    <td>Complementary Child Guest</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->COMPLEMENTARY_CHILD_GUEST_NO; ?></td>   
                                </tr>
                                <tr>
                                    <td>Guest on Payment Adult</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->GUEST_ON_PAYMENT_ADULT; ?></td> 
                                </tr>
                                <tr>
                                    <td>Guest on Payment Child</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->GUEST_ON_PAYMENT_CHILD; ?></td> 
                                </tr>
                                <tr>
                                    <td>Total Product Bill</td>
                                    <td> :&nbsp; </td>
                                    <td>
                                        <?php
                                            $p_name = explode("|", $lounge->PRICE_LIST);
                                            $total_product_price = array_sum($p_name);
                                            echo $total_product_price;
                                        ?>
                                    </td>   
                                </tr>
                                <tr>
                                    <td>Total Bill</td>
                                    <td> :&nbsp; </td>
                                    <td>
                                        <?php
                                            $total_bill = ($total_product_price+$lounge->GUEST_ON_PAYMENT_ADULT+$lounge->GUEST_ON_PAYMENT_CHILD);
                                            echo $total_bill;
                                        ?>
                                    </td>   
                                </tr>
                                <tr>
                                    <td>Remarks</td>
                                    <td> :&nbsp; </td>
                                    <td><?php echo $lounge->REMARKS; ?></td>    
                                </tr>
                                <?php if( count($product_trns) ) : ?>
                                <tr>
                                    <td>Product Details</td>
                                    <td> :&nbsp; </td>
                                    <td>
                                        <table class="table table-bordered table-striped table-responsive new_table">
                                            <tr>
                                                <th>Product Name</th>
                                                <th>Unit Price</th>
                                                <th>Quantity</th>
                                                <th>Total</th>
                                            </tr>
                                            <?php $x = array(); foreach( $product_trns as $val ) : $x[] = $val->PRODUCT_TOTAL; ?>
                                                <tr>
                                                    <td><?php echo $val->PRODUCT_NAME; ?></td>
                                                    <td><?php echo $val->UNIT_PRICE; ?></td>
                                                    <td><?php echo $val->QUANTITY; ?></td>
                                                    <td><?php echo $val->PRODUCT_TOTAL; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td><b>Total</b></td>
                                                    <td><b><?php echo array_sum($x);?></b></td>
                                                </tr>
                                        </table>
                                    </td>   
                                </tr>
                            <?php endif; ?>
                            </table> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>