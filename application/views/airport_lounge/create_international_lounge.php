<!DOCTYPE html>
<html lang="en">
<head>
	<title><?php echo $this->webspice->settings()->domain_name; ?>: Welcome</title>
	<meta name="keywords" content="" />
	<meta name="description" content="" />
	
	<?php include(APPPATH."views/global.php"); ?>
</head>

<body>
	<div id="wrapper">
		<div><?php include(APPPATH."views/header.php"); ?></div>
		
		<div id="page_create_domestic_lounge" class="main_container page_identifier">
			<div class="page_caption">International Lounge</div>
			<div class="page_body">
				<form id="frm_create_user" method="post" action="" data-parsley-validate>
					<fieldset class="divider"><legend>Please Enter International Lounge Information</legend></fieldset>

					<div class="stitle">* Mandatory Field</div>
					<div class="left_section custom-section-left">

						<input type="hidden" id="token" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="LOUNGE_ID" value="<?php if( isset($edit['LOUNGE_ID']) && $edit['LOUNGE_ID'] ){echo $this->webspice->encrypt_decrypt($edit['LOUNGE_ID'], 'encrypt');} ?>" />

						<?php
							// data declaretion
							$complimantery_adult_no = $settings->COMPLEMENTARY_ADULT_NO;
							$complimantery_child_no = $settings->COMPLEMENTARY_CHILD_NO;
							$complimantery_adult_cost = $settings->PER_COMPLEMENTARY_ADULT_COST;
							$complimantery_child_cost = $settings->PER_COMPLEMENTARY_CHILD_COST;
							$on_payment_adult_cost = $settings->PER_ON_PAYMENT_ADULT_COST;
							$on_payment_child_cost = $settings->PER_ON_PAYMENT_CHILD_COST;

						?>

						

						
						<div class="panel panel-primary custom-panel">
							<div class="panel-heading custom-heading">&nbsp;</div>
							<div class="panel-body custom-body">
								<table>
									<tr>
										<td>
											<div class="form_label custom-text-label">In Time*</div>
											<div>
												<input type="text"  class="date_time_picker_24 form-control" id="IN_TIME" name="IN_TIME" value="<?php echo set_value('IN_TIME',$edit['IN_TIME']); ?>"  required />
												<span class="fred"><?php echo form_error('IN_TIME'); ?></span>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form_label custom-text-label">Client ID*</div>
											<div>
												<input type="text" class="form-control" id="CLIENT_ID" name="CLIENT_ID" value="<?php echo set_value('CLIENT_ID',$edit['CLIENT_ID']); ?>" maxlength="51" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="50" data-parsley-type="digits" required />
												<span class="fred"><?php echo form_error('CLIENT_ID'); ?></span>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form_label custom-text-label">Card No*</div>
											<div>
												<input type="text" class="form-control" id="CARD_NO" name="CARD_NO" value="<?php echo set_value('CARD_NO',$edit['CARD_NO']); ?>" maxlength="21" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="20" data-parsley-type="digits" required />
												<span class="fred"><?php echo form_error('CARD_NO'); ?></span>
											</div>
										</td>

									</tr>
									<tr>
										<td>
											<input type="button" value="Search" class="btn btn-danger" id="SEARCH"/>
										</td>
									</tr>
								</table>
							</div>
						</div>
					</div>

					<div class="right_section custom-section-right">
						<div class="panel panel-primary custom-panel">
							<div class="panel-heading custom-heading">&nbsp;</div>
							<div class="panel-body custom-body">
								<table>
									<tr>
										<td>
											<div class="form_label custom-text-label">Client Name*</div>
											<div>
												<input type="text"  class="form-control" id="CLIENT_NAME" name="CLIENT_NAME" value="<?php echo set_value('CLIENT_NAME',$edit['CLIENT_NAME']); ?>"   readonly/>
												<span class="fred"><?php echo form_error('CLIENT_NAME'); ?></span>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form_label custom-text-label">Card Category*</div>
											<div>
												<input type="text" class="form-control" id="CARD_CATEGORY" name="CARD_CATEGORY" value="<?php echo set_value('CARD_CATEGORY',$edit['CARD_CATEGORY']); ?>"   readonly/>
												<span class="fred"><?php echo form_error('CARD_CATEGORY'); ?></span>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form_label custom-text-label">Card Type*</div>
											<div>
												<input type="text" class="form-control" id="CARD_TYPE" name="CARD_TYPE" value="<?php echo set_value('CARD_TYPE',$edit['CARD_TYPE']); ?>"   readonly/>
												<span class="fred"><?php echo form_error('CARD_TYPE'); ?></span>
											</div>
										</td>
									</tr>

									<tr style="display:none;">
										<td>
											<div class="form_label custom-text-label">Branch ID</div>
											<div>
												<input type="text" class="form-control" id="BRANCH_ID" name="BRANCH_ID" value="<?php echo set_value('BRANCH_ID',$edit['BRANCH_ID']); ?>"   readonly/>
												<span class="fred"><?php echo form_error('BRANCH_ID'); ?></span>
											</div>
										</td>
									</tr>
								</table>
							</div>
						</div>
						
					</div>


					<div clas="row">
						<div class="col-md-12">
							<div class="panel panel-primary custom-panel">
								<div class="panel-heading custom-heading">&nbsp;</div>
								<div class="panel-body custom-body">
									<div class="col-md-6">
										<table>
											<tr>
												<td colspan="2">
													<div class="form_label custom-text-label">Flight:</div>
													<div>

														<?php
														$flight = $this->db->query("SELECT * FROM TBL_FLIGHT_INFO")->result();
														?>
														<select id="dropdown_type" class="form-control input_l" name="FLIGHT_ID" required>
															<option value="">Select One</option>
															<?php foreach($flight as $v) : ?>
															<option value="<?php echo $v->FLIGHT_ID; ?>"><?php echo $v->FLIGHT_CODE ?></option>
															<?php endforeach; ?>


														</select>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Number of Adult Guest*</div>
												<div>
													<input type="text" class="form-control" id="NUMBER_OF_ADULT_GUEST" name="NUMBER_OF_ADULT_GUEST" value="<?php echo set_value('NUMBER_OF_ADULT_GUEST',$edit['NUMBER_OF_ADULT_GUEST']); ?>" maxlength="5" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="4" data-parsley-type="digits"  required />
													<span class="fred"><?php echo form_error('NUMBER_OF_ADULT_GUEST'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Number of Under 12 Age*</div>
												<div>
													<input type="text" class="form-control" id="NUMBER_OF_UNDER_TWELVE" name="NUMBER_OF_UNDER_TWELVE" value="<?php echo set_value('NUMBER_OF_UNDER_TWELVE',$edit['NUMBER_OF_UNDER_TWELVE']); ?>" maxlength="5" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="4" data-parsley-type="digits"  required />
													<span class="fred"><?php echo form_error('NUMBER_OF_UNDER_TWELVE'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Number of Total Guest*</div>
												<div>
													<input type="text" class="form-control" id="NUMBER_OF_GUEST" name="NUMBER_OF_TOTAL_GUEST" value="" maxlength="5" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="4" data-parsley-type="digits"   readonly />
													<span class="fred"><?php /*echo form_error('NUMBER_OF_GUEST');*/ ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">CM*</div>
												<div>
													<input type="text" class="form-control" id="CM" name="CM" value="<?php /*echo set_value('CM',$edit['CM']); */?>" maxlength="5" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="4" data-parsley-type="digits" readonly />
													<span class="fred"><?php /*echo form_error('CM');*/ ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Complimantery Guest (Allowed: <?php echo $complimantery_adult_no; ?>)</div>
												<div>
													<input type="text" class="form-control" id="COMPLIMENTARY_GUEST" name="COMPLEMENTARY_ADULT_GUEST_NO" value="" maxlength="5" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="4" data-parsley-type="digits" readonly />
													<span class="fred"><?php /*echo form_error('COMPLIMENTARY_GUEST');*/ ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Complimantery Under 12 Age (Allowed: <?php echo $complimantery_child_no; ?>)</div>
												<div>
													<input type="text" class="form-control" id="COMPLIMENTARY_UNDER_12" name="COMPLEMENTARY_CHILD_GUEST_NO" value="" maxlength="5" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="4" data-parsley-type="digits"  readonly />
													<span class="fred"><?php /*echo form_error('Under_12_age');*/ ?></span>
												</div>
											</td>
										</tr>
									</table>
								</div>
								<div class="col-md-6">
									<table>
										<tr>
											<td>
												<div class="form_label custom-text-label">Guest On Payment (Adult)</div>
												<div>
													<input type="text" class="form-control" id="GUEST_ON_PAYMENT_ADULT" name="GUEST_ON_PAYMENT_ADULT" value="" maxlength="11" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="12" data-parsley-type="digits" readonly />
													<span class="fred"><?php echo form_error('GUEST_ON_PAYMENT_ADULT'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Guest On Payment (Children)</div>
												<div>
													<input type="text" class="form-control" id="GUEST_ON_PAYMENT_CHILD" name="GUEST_ON_PAYMENT_CHILD" value="" maxlength="11" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="12" data-parsley-type="digits"  readonly />
													<span class="fred"><?php echo form_error('GUEST_ON_PAYMENT_CHILD'); ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Total Product Bill</div>
												<div>
													<input type="text" class="form-control" id="TOTAL_PRODUCT_BILL" name="TOTAL_PRODUCT_BILL" value="" maxlength="11" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="12" data-parsley-type="digits" readonly />
													<span class="fred"><?php /*echo form_error('Under_12_age');*/ ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Total Bill</div>
												<div>
													<input type="text" class="form-control" id="TOTAL_BILL" name="TOTAL_BILL" value="" maxlength="11" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="12" data-parsley-type="digits"  readonly />
													<span class="fred"><?php /*echo form_error('Under_12_age');*/ ?></span>
												</div>
											</td>
										</tr>
										<tr>
											<td>
												<div class="form_label custom-text-label">Remarks</div>
												<div>
													<textarea rows="5" class="form-control" cols="50" id="REMARKS" name="REMARKS" /><?php /*echo set_value('REMARKS',$edit['REMARKS']);*/ ?></textarea>
													<span class="fred"><?php /*echo form_error('REMARKS');*/ ?></span>
												</div>
											</td>
										</tr>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div clas="row">
					<div class="col-md-12">
						<div class="panel panel-primary custom-panel">
							<div class="panel-heading custom-heading">&nbsp;</div>
							<div class="panel-body custom-body">
								<table class="table table-bordered new_table_sm">
									<thead>
										<tr>
											<th style="min-width:120px">
												Products
											</th>
											<th style="min-width:120px">
												Unit Price
											</th>
											<th>
												Quantity
											</th>
											<th>
												Total amount
											</tr>
										</thead>
										<tbody>
											<tr id="add_another">
												<td>
													<div>
														<?php
														$product = $this->db->query("SELECT * FROM TBL_PRODUCT WHERE LOUNGE_TYPE=11")->result();
														?>
														<select id="" class="dr_product_list form-control input_l" name="PRODUCT_LIST[]" >
															<option value="">Select One</option>
															<?php foreach($product as $v) : ?>
															<option value="<?php echo $v->PRODUCT_ID; ?>"><?php echo $v->PRODUCT_NAME; ?></option>
														<?php endforeach; ?>
													</select>
												</div>
											</td>
											<td>
												<input type="text" id="unit_price" class="form-control custom_button unit_price" name="unit_price[]" readonly>	
											</td>
											<td>
												<input type="text" id="quantity" class="quantity_main form-control custom_button" name="quantity[]" maxlength="5" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="4" data-parsley-type="digits"readonly>	
											</td>
											<td>
												<input type="text" class="form-control custom_button total_amount" name="PRICE_LIST[]" readonly>		
											</td>
										</tr>

										<!-- additional more add product data -->
										<tr class="main_head_section" style="display:none;">
											<td>
												<div>
													<?php
													$product = $this->db->query("SELECT * FROM TBL_PRODUCT WHERE LOUNGE_TYPE=11")->result();
													?>
													<select id="" class="dr_product_list form-control input_l" name="PRODUCT_LIST[]">
														<option value="">Select One</option>
														<?php foreach($product as $v) : ?>
														<option value="<?php echo $v->PRODUCT_ID; ?>"><?php echo $v->PRODUCT_NAME; ?></option>
													<?php endforeach; ?>
												</select>
											</div>
										</td>
										<td>
											<input type="text" id="unit_price_main" class="unit_price form-control custom_button" name="unit_price[]" readonly>	
										</td>
										<td>
											<input type="text" id="quantity_main" class="quantity_main form-control custom_button" name="quantity[]" maxlength="5" data-parsley-validation-threshold="0" data-parsley-trigger="keyup" data-parsley-maxlength="4" data-parsley-type="digits" readonly>	
										</td>
										<td>
											<input type="text" id="total_amount_main" class="total_amount form-control custom_button" name="PRICE_LIST[]" readonly>		
										</td>
									</tr>
									<tr id="insert_before">
										<td colspan="2"></td>
										<td>Total Amount</td>
										<td><input type="text" class="form-control" id="grand_product_total_amount" name="grand_total_amount" value=""readonly />
											<span class="fred"><?php /*echo form_error('Under_12_age'); */?></span></td>
										</tr>
									</tbody>		
								</table>
								<div class="pull-right">

								</div>
								<input type="button" value="Add More" class="btn btn-danger" id="buttonn"/>
							</div>
						</div> 
					</div>
				</div>

				<div class="section_left custom-section-left">

					<div class="col-md-8" style="margin:0px 0 10px 0;padding:0;">
						<div class="col-md-2" style="padding:0;width:85px;"><input class="btn btn-success" type="submit" name="submit" value="&nbsp;Submit&nbsp;" /></div>
						<div class="col-md-2" style="padding:0px;width:85px;"><a href="<?php /*echo $url_prefix;*/ ?>" class="btn btn-danger" type="" name="cancel" value="Cancel" />&nbsp;Cancel&nbsp;</a></div>
						<div class="col-md-2" style="padding:0;"><a href="<?php /*echo $url_prefix;*/ ?>manage_international_lounge" class="btn btn-primary" type="" name="submit" value="Manage" />&nbsp;Manage&nbsp;</a></div>
					</div>
				</div>
			</form>

			<div class="float_clear_full">&nbsp;</div>


		</div>

	</div>

	<div id="footer_container"><?php include(APPPATH."views/footer.php"); ?></div>

</div>
</body>

<script type="text/javascript">

$('document').ready(function() {
	var complimantery_adult_allowed = <?php echo $complimantery_adult_no; ?>;
	var complimantery_child_no_allowed = <?php echo $complimantery_child_no; ?>;
	var complimantery_adult_cost = <?php echo $complimantery_adult_cost; ?>;
	var complimantery_child_cost = <?php echo $complimantery_child_cost; ?>;
	var on_payment_adult_cost = <?php echo $on_payment_adult_cost; ?>;
	var on_payment_child_cost = <?php echo $on_payment_child_cost; ?>;
	
	$('#NUMBER_OF_ADULT_GUEST, #NUMBER_OF_UNDER_TWELVE').keyup(function(){
		var no_of_adult_gest = parseInt($('#NUMBER_OF_ADULT_GUEST').val());
		if( !no_of_adult_gest || no_of_adult_gest < 1){
			no_of_adult_gest = 1;
		}
		
		var no_of_under_age = parseInt($('#NUMBER_OF_UNDER_TWELVE').val());
		if( !no_of_under_age || no_of_under_age < 1 ){
			no_of_under_age = 0;
		}
		
		if( no_of_adult_gest < (complimantery_adult_allowed+1) ){ 
			payment_on_guest_adult = 0; 
		}else if( no_of_adult_gest == (complimantery_adult_allowed+1) ){ 
			payment_on_guest_adult = 0; 
		}else{
			payment_on_guest_adult = (no_of_adult_gest - (complimantery_adult_allowed+1));
		}
		
		if( !payment_on_guest_adult ){ payment_on_guest_adult = 0; };
		
		var payment_adult = (on_payment_adult_cost * payment_on_guest_adult);
		
		if( no_of_under_age < complimantery_child_no_allowed ){ 
			payment_on_guest_ua = 0; 
		}else{
			payment_on_guest_ua = (no_of_under_age - complimantery_child_no_allowed);
		}
		
		if( !payment_on_guest_ua ){ payment_on_guest_ua = 0; };
		
		var payment_ua = (on_payment_child_cost * payment_on_guest_ua);
		
		var total_product_bill = parseInt($('#TOTAL_PRODUCT_BILL').val());
		if( !total_product_bill ){ total_product_bill = 0; }
		
		//$('#NUMBER_OF_ADULT_GUEST').val(no_of_adult_gest);
		//$('#NUMBER_OF_UNDER_TWELVE').val(no_of_under_age);
		
		$('#NUMBER_OF_GUEST').val( no_of_adult_gest+no_of_under_age );
		$('#CM').val(1);
		$('#COMPLIMENTARY_GUEST').val(payment_on_guest_adult);
		$('#COMPLIMENTARY_UNDER_12').val(payment_on_guest_ua);
		
		$('#GUEST_ON_PAYMENT_ADULT').val(payment_adult);
		$('#GUEST_ON_PAYMENT_CHILD').val(payment_ua);
		
		
		$('#TOTAL_BILL').val( total_product_bill + payment_adult + payment_ua );
	});
/*	
	$("#NUMBER_OF_ADULT_GUEST, #NUMBER_OF_UNDER_TWELVE").on('keyup', function() {

		var adult_guest = $("#NUMBER_OF_ADULT_GUEST").val();
		var child_guest = $("#NUMBER_OF_UNDER_TWELVE").val();

		if($(this).attr('class')=='quantity_main form-control custom_button'){
			var quantity_id = $(this).attr('id');
		}
		else
			var quantity_id = "quantity";

		var q_id_no= quantity_id.substr(8);
		var quantity_tmp ="quantity"+q_id_no;
		var unit_price_tmp ="unit_price"+q_id_no;
		var total_amount_tmp ="total_amount"+q_id_no;
		var quantity = $('#'+quantity_tmp).val();
		var unit_price = $('#'+unit_price_tmp).val();
		var total_product;
		if (quantity==""){
			total_product=0;
			$('#'+total_amount_tmp).val(total_product);
			$('#grand_total_amount').val(parseInt(sum));
			$('#TOTAL_PRODUCT_BILL').val(parseInt(total_product));

		}else
		{
			total_product=parseInt(quantity) * parseInt(unit_price)
			$('#'+total_amount_tmp).val(total_product);

		}

			//calculation
			var total_input = $('.quantity_main').length-1;
			var sum=0;
			for(count=0;count<total_input;count++)
			{
				if(count==0)
				{
					var tmp_id ='total_amount';
					//sum += $('#'+tmp_id).val();
				}
				else
				{
					var tmp_id ='total_amount'+count;
				}
				
				sum += parseInt($('#'+tmp_id).val());
				
			}
			$('#grand_total_amount').val(parseInt(sum));
			$('#TOTAL_PRODUCT_BILL').val(parseInt(sum));
			
			//if(quantity)
			//{
				
				//$('#TOTAL_PRODUCT_BILL').val(parseInt(sum));
			//}
			

			//guest
			( child_guest == "" ) ? child_guest = 0 : child_guest = child_guest;
			( adult_guest == "" ) ? adult_guest = 0 : adult_guest = adult_guest;

			$("#NUMBER_OF_GUEST").val(parseInt(adult_guest) + parseInt(child_guest));
			$("#CM").val(1);

			var complimantery_adult_no = <?php echo $complimantery_adult_no; ?>;
			var complimantery_child_no = <?php echo $complimantery_child_no; ?>;
			var complimantery_adult_cost = <?php echo $complimantery_adult_cost; ?>;
			var complimantery_child_cost = <?php echo $complimantery_child_cost; ?>;
			var on_payment_adult_cost = <?php echo $on_payment_adult_cost; ?>;
			var on_payment_child_cost = <?php echo $on_payment_child_cost; ?>;

			// if( adult_guest == "" ) {
			// 	$("#GUEST_ON_PAYMENT_ADULT").val(0);
			// }

			var guest_on_payment_adult;
			
			if(adult_guest<(complimantery_adult_no+1)){
				$("#GUEST_ON_PAYMENT_ADULT").val(0);
				guest_on_payment_adult = 0;
				$("#COMPLIMENTARY_GUEST").val(0);
			}
			else
			{
				guest_on_payment_adult = (adult_guest - (complimantery_adult_no+1))*on_payment_adult_cost;
				$("#GUEST_ON_PAYMENT_ADULT").val(guest_on_payment_adult);
				$("#COMPLIMENTARY_GUEST").val(complimantery_adult_no);
			}


			var guest_on_payment_child;
			if(child_guest<(complimantery_child_no)){
				$("#GUEST_ON_PAYMENT_CHILD").val(0);
				$("#COMPLIMENTARY_UNDER_12").val(child_guest);
				guest_on_payment_child = 0;

			}
			else
			{
				guest_on_payment_child = (child_guest - (complimantery_child_no))*on_payment_child_cost;
				$("#GUEST_ON_PAYMENT_CHILD").val(guest_on_payment_child);
				$("#COMPLIMENTARY_UNDER_12").val(complimantery_child_no);
			}


			if(quantity==""){
				var total_bill = guest_on_payment_adult + guest_on_payment_child;
				switch( total_bill ) {
					case "":
					case "0":
					$("#TOTAL_BILL").val(0);
					break;

					default:
					$("#TOTAL_BILL").val(total_bill);
					break;
				}
			}
			else
			{
				var total_bill = guest_on_payment_adult + guest_on_payment_child+parseInt(sum);
				switch( total_bill ) {
					case "":
					case "0":
					$("#TOTAL_BILL").val(0);
					break;

					default:
					$("#TOTAL_BILL").val(total_bill);
					break;
				}
			}
		});
	*/

	$(".dr_product_list").on('change',function(){
		// verify duplicate item
		var item = $(this).val();
		var item_count = 0;
		if( item ){
			$(".dr_product_list").each(function(){
				if( item == $(this).val() ){
					item_count++;
				}
			});
			
			if( item_count > 1 ){
				alert('This item has been selected!');
				$(this).val("");
				return false;
			}
		}
		
		var price = $(this).closest('tr').find('.unit_price');
		
		$(this).closest('tr').find('.quantity_main').removeAttr('readonly');
		var product_value = $(this).val();
		var csrf_webspice_tkn = $("#token").val();
		$.ajax({
			type:'POST',
			url:'<?php echo $url_prefix; ?>test',
			data :{ product_id:product_value, csrf_webspice_tkn:csrf_webspice_tkn },
			success : function(data){
				var obj = JSON.parse(data);
							// console.log(obj.PRODUCT_ID);
							$(price).val(obj.UNIT_COST);
							// $('#quantity').val(obj.PRODUCT_NAME);
							// $('#total_amount').val(obj.LOUNGE_TYPE);
						}
					});
	});
	
	$('.quantity_main').keyup(function(){
		var qty = parseInt($(this).val());
		if( !qty ){ qty = 0; }
		var price = parseInt($(this).closest('tr').find('.unit_price').val());
		if( !price ){ price = 0; }
		var total_amount = $(this).closest('tr').find('.total_amount');
		$(total_amount).val(qty * price);
		get_total();
		
	}).responseText;
	
	function get_total(){
		var product_total = 0;
		$('.total_amount').each(function(){
			if( parseInt($(this).val()) > 0 ){
				product_total += parseInt($(this).val());
			}
		});
		var total_product_bill = product_total;
		//alert(product_total);
		$('#grand_product_total_amount').val(total_product_bill);
		$('#TOTAL_PRODUCT_BILL').val(total_product_bill);
		
		var payment_on_guest = parseInt($('#GUEST_ON_PAYMENT_ADULT').val());
		if( !payment_on_guest ){ payment_on_guest = 0; }
		var payment_on_children = parseInt($('#GUEST_ON_PAYMENT_CHILD').val());
		if( !payment_on_children ){ payment_on_children = 0; }
		
		$('#TOTAL_BILL').val(total_product_bill + payment_on_guest + payment_on_children);
	}
});
</script>

</html>