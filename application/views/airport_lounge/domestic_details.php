<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $this->webspice->settings()->domain_name; ?>: Welcome</title>
    <meta name="keywords" content="" />
    <meta name="description" content="" />

    <?php include(APPPATH."views/global.php"); ?>
    <style>
    .information_table tr{
    		height:30px;
    	}	
    </style>


<!-- Add the event loader to the body tag as below -->

</head>

<body onLoad="marqueeTitle()">
<div id="wrapper">
    <div><?php include(APPPATH."views/header.php"); ?></div>

    <div id="page_company_details" class="main_container page_identifier">
        <div class="page_caption">Domestic Lounge</div>
        <div class="page_body table-responsive">
            <form id="frm_filter" method="post" action="" data-parsley-validate>
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                <table style="width:auto;"> 
                    <tr>
                        <td colspan="10">
                            <a class="btn btn-success" href="<?php echo $url_prefix; ?>manage_domestic_lounge/domestic_print_details/<?php echo $this->webspice->encrypt_decrypt($lounge->LOUNGE_ID, 'encrypt'); ?>" target="_blank">Print</a>
                            <a class="btn btn-primary" href="<?php echo $url_prefix; ?>manage_domestic_lounge">Back</a>
                        </td>
                    </tr>
                </table>
            </form>

            <br />
            <div class="row">
            	<div class="col-md-12 col-xs-12">
		           <div class="panel panel-info">
						<div class="panel-heading text-center " style="background:#337AB7;color:#fff">Domestic Lounge Details</div>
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
           
    </div><!--end .page_body-->
    <div><?php include(APPPATH."views/footer.php"); ?></div>
</div>
</body>
</html>