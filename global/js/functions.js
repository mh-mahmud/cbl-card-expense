//<!--
var url_prefix = '/cbl.card/'; /*should be start and end with / (slash)*/
$(document).ready(function(){
	init();
});



init = function(){
	common_functions();
	
	if( $("#header_container").length ){
		header_footer();
	}
	
	var page = $('#wrapper').find('.page_identifier').attr('id');
	switch(page){
		case 'page_index': page_index(); break;
		case 'page_create_head': page_create_head(); break;
		case 'page_create_domestic_lounge': page_create_domestic_lounge(); break;
		case 'page_upload_merchant_bill'	: page_upload_merchant_bill();break;
		case 'page_create_expenditure'	: page_create_expenditure();break;
	}
	
	$("input[type=submit]").click(function(){
		$('.chzn-select,#nic_editor').hide();
	});
};


common_functions = function(){
	/*action confirmation*/
	$('.confirmation').live('click', function(){
		if(confirm('Do you really want to perform this action?')){
			return true;
		}else{
			return false;	
		}
	});
	
	/*chosen select box*/
	if(typeof chosen == 'function'){
		$('.chzn-select').chosen();
	}
	
	/*date picker*/
	$('.date_time_picker_24').datetimepicker({
		format:'Y-m-d H:i:s',
		 allowTimes:[
		  '00:00', '00:30', '01:00', '01:30',
		  '02:00', '02:30', '03:00', '03:30',
		  '04:00', '04:30', '05:00', '05:30',
		  '06:00', '06:30', '07:00', '07:30',
		  '08:00', '08:30', '09:00', '09:30',
		  '10:00', '10:30', '11:00', '11:30',
		  '12:00', '12:30', '13:00', '13:30',
		  '14:00', '14:30', '15:00', '15:30',
		  '16:00', '16:30', '17:00', '17:30',
		  '18:00', '18:30', '19:00', '19:30',
		  '20:00', '20:30', '21:00', '21:30',
		  '22:00', '22:30', '23:00', '23:30'
 		]
	});
	
	$('.date_picker').datetimepicker({timepicker:false,format:'Y-m-d'});
	$('.month_picker').datetimepicker({timepicker:false,format:'Y-m'});
	
	/*meassge show and hide after few milli-second*/
	if( $("#message_board").length ){
		$('#message_board').delay(9000).hide('slow');	
	}
	
	$('.refresh').live('click', function(){
		location.href = location.href;
	});
	
	$('.spin').hover(function(){
		$(this).animateRotate(360, 300);
	},function(){
		$(this).animateRotate(-360, 300);	
	});
	
	/*drop-down box -> for small screen*/
	$('.list_for_small_screen').change(function(){
		var get_title = $(this).val();
		if(get_title){
			location.href = get_title;
		}
	});
	
	/*custom place holder for input box*/
	$('.placeholder .caption').each(function(){
		var pre_obj = $(this).prev();
		var pos = pre_obj.position();
		$(this).css('top', (pos.top+4) );
		$(this).css('padding-top', pre_obj.css('padding-top'));
		$(this).css('padding-right', pre_obj.css('padding-right'));
		$(this).css('padding-bottom', pre_obj.css('padding-bottom'));
		$(this).css('padding-left', pre_obj.css('padding-left'));
	});

};

header_footer = function(){

};

page_index = function(){

};

page_create_head = function(){

	$('#COST_CENTER_ID').change(function(){


	$('#dropdown_type').change(function(){
		if( $('#dropdown_type').val()=='fixed' ){
			$('.section_variable').hide();
			$('.section_variable_btn').hide();
			$('.new_sub_head').remove();
			$('.section_fixed').show('slow');
			
		}else if( $('#dropdown_type').val()=='variable' ){
			$('.section_fixed').hide();
			$('.section_variable_btn').show('slow');
			
		}else if( $('#dropdown_type').val()=='na' ){
			$('.section_fixed').hide();
			$('.section_variable').hide();
			$('.new_sub_head').remove();
			$('.section_variable_btn').hide();
		}

	});
	});

	$('#button').click(function(){
        $('.section_variable_main_panel').clone().insertBefore(".section_variable_btn").attr('class','new_sub_head').css('display','block');
        if( $('.new_sub_head').length == 1)
        {
        	$('.remove_variable_button').css('display','block');
        }

      	
     });



	$('#button_another').click(function(){
	
      $('.main_head_section').clone().insertAfter("#add_another").attr('class','new_main_head_section').removeAttr("style");

     });

     $('#remove_variable_button').click(function(){
     	$('.new_sub_head:last').remove();
     	if( $('.new_sub_head').length <= 0)
        {
        	$('.remove_variable_button').css('display','none');
        }
     });
     $('#COST_CENTER_ID').change(function(){
		var cost_center_id = $(this).val();
		var token = $('#token').val();
		$.ajax({
			type:"POST",
			url:url_prefix+'cost_center_list',
			data:{cost_center_id:cost_center_id,csrf_webspice_tkn:token},
			success:function(data){
				$('#HEAD_ID').empty();
				$('#HEAD_ID').append(data);
			}
		});
		// alert(cost_center_id);
	});  


};

page_create_domestic_lounge = function(){
	var i =0;
	$('#buttonn').click(function(){
		$('.main_head_section').clone(true).insertBefore('#insert_before').attr('class','new_main_product').removeAttr("style");
  });



		$('#SEARCH').click(function(){
			var client_id = $('#CLIENT_ID').val();
			var card_no = $('#CARD_NO').val();
			var csrf_webspice_tkn = $("#token").val();
			if(client_id=='' )
			alert("Please Insert Client ID");
			else if (card_no=='') 
			alert("Please Insert Card No");
			else{
			$.ajax({
				type:'POST',
				url: url_prefix + 'get_cust_api',
				data :{ client_id:client_id, card_no:card_no, csrf_webspice_tkn:csrf_webspice_tkn },
				success : function(data){
					//alert(data); 
					//return false;
					var obj = JSON.parse(data);
					$('#CLIENT_NAME').val(obj.customer_name);
					$('#CARD_CATEGORY').val(obj.card_category);
					$('#CARD_TYPE').val(obj.card_type);
					$('#BRANCH_ID').val(obj.branch_id);
				}
			});
		}
		});
 };	


function duplicate_chack(class_name) {
  var selects = $(class_name);
  var values = [];
  for(i=0;i<selects.length;i++) {
    var select = selects[i];
    if(values.indexOf(select.value)>-1) {
    	return true; break;
    }else{
    	if(select.value){
    		values.push(select.value);
    	}
    }
  }
  
  return false;
}

//check the parameter value is number or not
IsNumeric = function(num){
	var ValidChars = "0123456789";
	var IsNumber = true;
	var Char;
	
	for(i = 0; i < num.length && IsNumber == true; i++) { 
		Char = num.charAt(i); 
		if( ValidChars.indexOf(Char) == -1){
			IsNumber = false;
		}
	}
	return IsNumber;
};

IsFloat = function(num){
	var ValidChars = "0123456789.";
	var IsNumber = true;
	var Char;
	
	for(i = 0; i < num.length && IsNumber == true; i++) { 
		Char = num.charAt(i); 
		if( ValidChars.indexOf(Char) == -1){
			IsNumber = false;
		}
	}
	
	if( IsNumber && !isNaN ( parseFloat ( num )) ) {
		return true;
	}
	
	return false;
};

//check email address is valid or not
checkemail = function(val){
	//return (val.indexOf(".") > 2) && (val.indexOf("@") > 0);
	var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
	var address = val;
	if(reg.test(address) == false) {
	  return false;
	}

	return true;
};

page_upload_merchant_bill	= function()
{
	$('#MERCHANT_ID').change(function(){
		var merchant_id = $(this).val();
		var token = $('#token').val();
		$.ajax({
			type:"POST",
			url:url_prefix+'offer_list',
			data:{merchant_id:merchant_id,csrf_webspice_tkn:token},
			success:function(data){
				$('#OFFER_ID').empty();
				$('#OFFER_ID').append(data);
			}
		});
		//alert(merchant_id);
	});
};
page_create_expenditure = function()
{
	$('#COST_CENTER_ID').change(function(){
		var cost_center_id = $(this).val();
		var token = $('#token').val();
		$('.cost_center_spinner').show();
		$('#respective_branch').hide();
		$.ajax({
			type:"POST",
			url:url_prefix+'cost_center_list',
			data:{cost_center_id:cost_center_id,csrf_webspice_tkn:token},
			success:function(data){
				$('.cost_center_spinner').hide();
				$('#HEAD_ID').empty();
				$('#HEAD_ID').append(data);
			}
		});
	});
	$('#HEAD_ID').change(function(){
		var head_id = $(this).val();
		var token = $('#token').val();
		$('.respective_branch_verify_spinner').show();
		$('#respective_branch').hide();
		$.ajax({
			type:"POST",
			url:url_prefix+'respective_branch_verify',
			data:{head_id:head_id,csrf_webspice_tkn:token},
			success:function(data){
				$('.respective_branch_verify_spinner').hide();
				if (data=="found"){
					//alert("done");
					$('#respective_branch').show();
					}
			}
		});
	});
};

//-->