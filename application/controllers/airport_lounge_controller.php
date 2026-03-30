<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Airport_lounge_controller extends CI_Controller {
	function __construct(){
		parent::__construct();
	}
	
	/*
	>> Error log should be added prefix Error:
	Log Prefix:
	login_attempt - Login Ateempt
	login_success
	unauthorized_access
	password_retrieve_request
	password_changed
	*/

	
	// code for domestic lounge
	public function domestic_lounge($data=null) {
		
		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'domestic_lounge');
		$this->webspice->permission_verify('domestic_lounge');
		$settings = $this->db->query("SELECT * FROM TBL_LOUNGE_SETTINGS WHERE TYPE_NAME LIKE '%domestic%'")->row();
		$data['settings'] = $settings;
		// dd($data);


		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
			'LOUNGE_ID'=>null,
			'LOUNGE_SETTINGS_ID'=>$data['settings']->LOUNGE_SETTING_ID,
			'HEAD_ID'=>10,
			'IN_TIME'=>null,
			'CLIENT_ID'=>null,  
			'CARD_NO'=>null,
			'CLIENT_NAME'=>null,
			'CARD_CATEGORY'=>null,
			'CARD_TYPE'=>null,
			'BRANCH_ID'=>null,
			'FLIGHT_ID'=>null,
			'NUMBER_OF_ADULT_GUEST'=>null,
			'NUMBER_OF_UNDER_TWELVE'=>null,
			'COMPLEMENTARY_ADULT_GUEST_NO'=>null,
			'COMPLEMENTARY_CHILD_GUEST_NO'=>null,
			'GUEST_ON_PAYMENT_ADULT'=>null,
			'GUEST_ON_PAYMENT_CHILD'=>null,
			'PRODUCT_LIST'=>null,
			'PRICE_LIST'=>null,
			'REMARKS'=>null,
			'CREATED_BY'=>null,
			'CREATED_DATE'=>null
			);
		}

		// dd($data);
		
		$this->load->library('form_validation');
		// $this->form_validation->set_rules('LOUNGE_ID','lounge id','required|trim|xss_clean');
		// $this->form_validation->set_rules('LOUNGE_SETTINGS_ID','lounge settings id','required|trim|xss_clean');
		// $this->form_validation->set_rules('HEAD_ID','head id','required|trim|xss_clean');
		$this->form_validation->set_rules('IN_TIME','In time','required|trim|xss_clean');
		$this->form_validation->set_rules('CLIENT_ID','Client id','required|trim|xss_clean');
		$this->form_validation->set_rules('CARD_NO','Card NO','required|trim|xss_clean');
		$this->form_validation->set_rules('CLIENT_NAME','Name','trim|xss_clean');
		$this->form_validation->set_rules('CARD_CATEGORY','card category','trim|xss_clean');
		$this->form_validation->set_rules('CARD_TYPE','card type','trim|xss_clean');
		$this->form_validation->set_rules('FLIGHT_ID','flight info','required|trim|xss_clean');
		$this->form_validation->set_rules('NUMBER_OF_ADULT_GUEST','number of adult guest','required|trim|xss_clean');
		$this->form_validation->set_rules('NUMBER_OF_UNDER_TWELVE','number of under twelve','required|trim|xss_clean');
		$this->form_validation->set_rules('COMPLEMENTARY_ADULT_GUEST_NO','number of under twelve','required|trim|xss_clean');
		$this->form_validation->set_rules('COMPLEMENTARY_CHILD_GUEST_NO','number of under twelve','required|trim|xss_clean');
		$this->form_validation->set_rules('GUEST_ON_PAYMENT_ADULT','guest on payment','required|trim|xss_clean');
		$this->form_validation->set_rules('GUEST_ON_PAYMENT_CHILD','guest on payment under twelve','required|trim|xss_clean');
		$this->form_validation->set_rules('PRODUCT_LIST','product list','xss_clean');
		$this->form_validation->set_rules('PRICE_LIST','price list','xss_clean');
		$this->form_validation->set_rules('REMARKS','In time','trim|xss_clean');
		// $this->form_validation->set_rules('CREATED_BY','created by','required|trim|xss_clean');
		// $this->form_validation->set_rules('CREATED_DATE','created date','required|trim|xss_clean');

		if( !$this->form_validation->run() ){

			$this->load->view('airport_lounge/create_domestic_lounge', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('LOUNGE_ID');
		// dd($input);

		// dd(array_filter($input->PRODUCT_LIST));
		
		#duplicate test
		//$this->webspice->db_field_duplicate_test("SELECT * FROM TBL_DOMESTIC_LOUNGE WHERE USER_EMAIL=?", array( $input->register_email), 'You are not allowed to enter duplicate email', 'USER_ID', $input->user_id, $data, 'user/create_user');

		#array to list
		$product_list = array_filter($input->PRODUCT_LIST);
		// dd($product_list);
		if(count($product_list)) {
			$product_list = implode("|", $product_list);
		}
		else {
			$product_list = "";
		}
		
		// dd($product_list);
		// $product_list = substr($product_list, 0, -1);
		
		$price_list = array_filter($input->PRICE_LIST);
		// dd($price_list);
		if(count($price_list)) {
			$price_list = implode("|", $price_list);
		}
		else {
			$price_list = 0;
		}

		$list_product = array_filter($input->PRODUCT_LIST);
		$unit_price = array_filter($input->unit_price);
		$quantity = array_filter($input->quantity);
		// dd($list_product);

		// foreach($unit_price as $key=>$pro) {
		// 	echo $key . '=>' . $pro . '<br />';
		// }
		
		// exit();


		
		# remove cache
		$this->webspice->remove_cache('domestic_lounge');
		
		# update process
		// if( $input->ID ){
		// 	#update query
		// 	$sql = "
		// 	UPDATE TBL_DOMESTIC_LOUNGE SET IN_TIME=?, CLIENT_ID=?, CARD_NO=?, NAME=?, CARD_CATEGORY=?, CARD_TYPE=?, FLIGHT_INFO=?, NUMBER_OF_GUEST=?, COMPLIMENTARY_GUEST=?, BILL_AMOUNT=?, PAID_AMOUNT=?,REMARKS=?, UPDATE_DATE=?, UPDATE_BY=? WHERE ID=?";
		// 	$this->db->query($sql, array($input->IN_TIME, $input->CLIENT_ID, $input->CARD_NO, $input->NAME, $input->CARD_CATEGORY, $input->CARD_TYPE, $input->FLIGHT_INFO, $input->NUMBER_OF_GUEST, $input->COMPLIMENTARY_GUEST, $input->BILL_AMOUNT, $input->PAID_AMOUNT,$input->REMARKS, $this->webspice->now(), $this->webspice->get_user_id(), $input->ID)); 

		// 	$this->webspice->message_board('Record has been updated!');
		// 	$this->webspice->force_redirect($url_prefix.'manage_domestic_lounge');
		// 	return false;
		// }

		// start db transectoin
		$this->db->trans_begin();
		
		#create domestic lounge information
		$new_squence = $this->webspice->getLastInserted('TBL_AIRPORT_LOUNGE','LOUNGE_ID');
		 /*dd($new_squence+1);*/
		$sql = "
		INSERT INTO TBL_AIRPORT_LOUNGE
		(LOUNGE_ID,LOUNGE_SETTINGS_ID,HEAD_ID,IN_TIME, CLIENT_ID, CARD_NO, CLIENT_NAME, CARD_CATEGORY, CARD_TYPE,BRANCH_ID, FLIGHT_ID, NUMBER_OF_ADULT_GUEST,NUMBER_OF_UNDER_TWELVE,COMPLEMENTARY_ADULT_GUEST_NO,COMPLEMENTARY_CHILD_GUEST_NO,GUEST_ON_PAYMENT_ADULT,GUEST_ON_PAYMENT_CHILD,PRODUCT_LIST,PRICE_LIST,REMARKS, CREATED_DATE, CREATED_BY)
		VALUES
		(?, ?, ?,TO_DATE(?,'yyyy-mm-dd hh24:mi:ss'), ?, ?, ?,?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,TO_DATE(?,'yyyy-mm-dd hh24:mi:ss') , ?)";
		$this->db->query($sql,
		 array($new_squence+1,$data['settings']->LOUNGE_SETTING_ID,10,$input->IN_TIME,$input->CLIENT_ID,$input->CARD_NO,$input->CLIENT_NAME,$input->CARD_CATEGORY,$input->CARD_TYPE,$input->BRANCH_ID,$input->FLIGHT_ID,$input->NUMBER_OF_ADULT_GUEST,$input->NUMBER_OF_UNDER_TWELVE,$input->COMPLEMENTARY_ADULT_GUEST_NO,$input->COMPLEMENTARY_CHILD_GUEST_NO,$input->GUEST_ON_PAYMENT_ADULT,$input->GUEST_ON_PAYMENT_CHILD,$product_list,$price_list,$input->REMARKS,$this->webspice->now(),$this->webspice->get_user_id()));

		// if( $this->db->trans_status() === false ) {
		// 	$this->db->trans_rollback();
		// 	$this->webspice->message_board('We could not execute your request. Please try again or report to authority.');
		// 	$this->webspice->force_redirect($url_prefix);
		// 	return false;
		// }
		// else {
		// 	$this->db->trans_commit();
		// }

		if( count($list_product) ) {
			// $j=1;
			foreach( $list_product as $key => $val ) {
				$sql2 = "
				INSERT INTO TBL_PRODUCT_TRANSECTION
				(LOUNGE_ID,PRODUCT_ID,UNIT_PRICE,QUANTITY, PRODUCT_TOTAL)
				VALUES
				(?, ?, ?, ?, ?)";
				$result2 = $this->db->query($sql2, array($new_squence+1, $val, $unit_price[$key], $quantity[$key], ($unit_price[$key]*$quantity[$key])));

				// $j++;
			}

			if( $this->db->trans_status() === false ) {
				$this->db->trans_rollback();
				$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
				$this->webspice->force_redirect($url_prefix . 'domestic_lounge');
				return false;
			}
			else {
				$this->db->trans_commit();
			}
		}
		
		if( $this->db->trans_status() === false ){
			$this->db->trans_rollback();
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'domestic_lounge');
			return false;
		}
		else {
			$this->db->trans_commit();
			$this->webspice->message_board('Domestic lounge client information has been inserted');
			$this->webspice->force_redirect($url_prefix . 'manage_domestic_lounge');
		}
		$this->db->trans_off();
		
	}

	// code for manage domestic lounge
	
	Public function manage_domestic_lounge(){

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_domestic_lounge');
		$this->webspice->permission_verify('manage_domestic_lounge');

		$this->load->database();
	    $orderby = ' ORDER BY TBL_AIRPORT_LOUNGE.LOUNGE_ID DESC ';
	    $groupby = null;
	    $where = ' WHERE TBL_AIRPORT_LOUNGE.HEAD_ID=10 ';
	    $page_index = 0;
	    $no_of_record = 2;
	    $limit = null;
	    $filter_by = 'Last Created';
	    $data['pager'] = null;
	    $criteria = $this->uri->segment(2);
	    $key = $this->uri->segment(3);
	    if ($criteria == 'page') {
	    	$page_index = (int)$key; 
	    	$page_index < 0 ? $page_index=0 : $page_index=$page_index;
	    }

			$initialSQL = "
			SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME
			FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID
			";
	    
	   	# filtering records
	    if( $this->input->post('filter') ){
				$result = $this->webspice->filter_generator(
				$TableName = 'TBL_AIRPORT_LOUNGE', 
				$InputField = array(), 
				$Keyword = array('IN_TIME','CLIENT_ID','CARD_NO', 'CLIENT_NAME', 'CARD_CATEGORY', 'CARD_TYPE', 'BRANCH_ID', 'NUMBER_OF_ADULT_GUEST', 'NUMBER_OF_UNDER_TWELVE', 'COMPLEMENTARY_ADULT_GUEST_NO', 'REMARKS', 'TBL_FLIGHT_INFO.FLIGHT_NAME'),
				$AdditionalWhere = ' TBL_AIRPORT_LOUNGE.HEAD_ID=10 ',
				$DateBetween = array()
				);

				$result['where'] ? $where = $result['where'] : $where=$where;
				$result['filter'] ? $filter_by = $result['filter'] : $filter_by=$filter_by;
	   	}

	    # action area
	    switch ($criteria) {
	     	case 'print':
			case 'csv':
				// echo "Hello";
				if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
					$_SESSION['sql'] = $initialSQL . $where . $orderby;
					$_SESSION['filter_by'] = $filter_by;
				}

				$record = $this->db->query( $_SESSION['sql'] );										 		
				$data['get_record'] = $record->result();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('airport_lounge/print_domestic',$data);
				return false;
			break;

	        case 'domestic_print_details':
	        // echo "Hello World";
	        // return false;
	        	$lounge_id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$lounge = $this->db->query("SELECT * FROM TBL_AIRPORT_LOUNGE WHERE LOUNGE_ID=".$lounge_id)->row();
				$product_trns = $this->db->query("SELECT TBL_PRODUCT_TRANSECTION.*, TBL_PRODUCT.PRODUCT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_PRODUCT_TRANSECTION ON TBL_PRODUCT_TRANSECTION.LOUNGE_ID = TBL_AIRPORT_LOUNGE.LOUNGE_ID INNER JOIN TBL_PRODUCT ON TBL_PRODUCT.PRODUCT_ID = TBL_PRODUCT_TRANSECTION.PRODUCT_ID WHERE TBL_AIRPORT_LOUNGE.LOUNGE_ID=".$lounge_id)->result();

				$data['lounge'] = $lounge;
				$data['product_trns'] = $product_trns;

				// dd($data);

				// $data['get_record'] = $record->result();
				// $data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('airport_lounge/print_domestic_details',$data);
				return false;
	        break;

				case 'edit':
	          $this->webspice->edit_generator($TableName='TBL_DOMESTIC_LOUNGE', $KeyField='ID', $key, $RedirectController='airport_lounge_controller', $RedirectFunction='domestic_lounge', $PermissionName='domestic_lounge,manage_domestic_lounge', $StatusCheck=null, $Log='edit_domestic_lounge');
	          return false;
	          break;
	          
	 			case 'inactive':
	      		$this->webspice->action_executer($TableName='TBL_OPTION', $KeyField='OPTION_ID', $key, $RedirectURL='manage_option', $PermissionName='manage_option', $StatusCheck=7, $ChangeStatus=-7, $RemoveCache='option', $Log='inactive_option');
						return false;	
	          break; 

				case 'active':
						$this->webspice->action_executer($TableName='TBL_OPTION', $KeyField='OPTION_ID', $key, $RedirectURL='manage_option', $PermissionName='manage_option', $StatusCheck=-7, $ChangeStatus=7, $RemoveCache='option', $Log='active_option');
						return false;	
				break;

			case 'view_details':
				$lounge_id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$lounge = $this->db->query("SELECT * FROM TBL_AIRPORT_LOUNGE WHERE LOUNGE_ID=".$lounge_id)->row();
				$product_trns = $this->db->query("SELECT TBL_PRODUCT_TRANSECTION.*, TBL_PRODUCT.PRODUCT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_PRODUCT_TRANSECTION ON TBL_PRODUCT_TRANSECTION.LOUNGE_ID = TBL_AIRPORT_LOUNGE.LOUNGE_ID INNER JOIN TBL_PRODUCT ON TBL_PRODUCT.PRODUCT_ID = TBL_PRODUCT_TRANSECTION.PRODUCT_ID WHERE TBL_AIRPORT_LOUNGE.LOUNGE_ID=".$lounge_id)->result();

				$data['lounge'] = $lounge;
				$data['product_trns'] = $product_trns;

				// dd($data);

				$this->load->view('airport_lounge/domestic_details', $data);
				return false;
			break;
	    }
	    
	    # default
	    $sql = $initialSQL . $where . $groupby . $orderby;
	    #dd($sql);
	    # only for pager
	 //    if( $criteria == 'page' ){
	 //    	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
	 //    		$sql = $sql;
	 //    	}
	 //    	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
	 //    	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
	 //    	$sql = $sql . $limit;
	 //    }
	    
		// #load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_domestic_lounge/page/', 10 );
		// }
	    
	    $_SESSION['sql'] = $sql;
	    $_SESSION['filter_by'] = $filter_by;
	    $result = $this->db->query($sql)->result();

	    // echo "<pre>";
	    // print_r($result);
	    // exit();
	  	
		$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;

		$this->load->view('airport_lounge/manage_domestic_lounge', $data);

	}
	// code for International lounge
	public function international_lounge($data=null) {
		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'international_lounge');
		$this->webspice->permission_verify('international_lounge');
		$settings = $this->db->query("SELECT * FROM TBL_LOUNGE_SETTINGS WHERE TYPE_NAME LIKE '%international%'")->row();
		$data['settings'] = $settings;


		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
			'LOUNGE_ID'=>null,
			'LOUNGE_SETTINGS_ID'=>$data['settings']->LOUNGE_SETTING_ID,
			'HEAD_ID'=>11,
			'IN_TIME'=>null,
			'CLIENT_ID'=>null,  
			'CARD_NO'=>null,
			'CLIENT_NAME'=>null,
			'CARD_CATEGORY'=>null,
			'CARD_TYPE'=>null,
			'BRANCH_ID'=>null,
			'FLIGHT_ID'=>null,
			'NUMBER_OF_ADULT_GUEST'=>null,
			'NUMBER_OF_UNDER_TWELVE'=>null,
			'COMPLEMENTARY_ADULT_GUEST_NO'=>null,
			'COMPLEMENTARY_CHILD_GUEST_NO'=>null,
			'GUEST_ON_PAYMENT_ADULT'=>null,
			'GUEST_ON_PAYMENT_CHILD'=>null,
			'PRODUCT_LIST'=>null,
			'PRICE_LIST'=>null,
			'REMARKS'=>null,
			'CREATED_BY'=>null,
			'CREATED_DATE'=>null
			);
		}

		// dd($data);
		
		$this->load->library('form_validation');
		// $this->form_validation->set_rules('LOUNGE_ID','lounge id','required|trim|xss_clean');
		// $this->form_validation->set_rules('LOUNGE_SETTINGS_ID','lounge settings id','required|trim|xss_clean');
		// $this->form_validation->set_rules('HEAD_ID','head id','required|trim|xss_clean');
		$this->form_validation->set_rules('IN_TIME','In time','required|trim|xss_clean');
		$this->form_validation->set_rules('CLIENT_ID','Client id','required|trim|xss_clean');
		$this->form_validation->set_rules('CARD_NO','Card NO','required|trim|xss_clean');
		$this->form_validation->set_rules('CLIENT_NAME','Name','trim|xss_clean');
		$this->form_validation->set_rules('CARD_CATEGORY','card category','trim|xss_clean');
		$this->form_validation->set_rules('CARD_TYPE','card type','trim|xss_clean');
		$this->form_validation->set_rules('FLIGHT_ID','flight info','required|trim|xss_clean');
		$this->form_validation->set_rules('NUMBER_OF_ADULT_GUEST','number of adult guest','required|trim|xss_clean');
		$this->form_validation->set_rules('NUMBER_OF_UNDER_TWELVE','number of under twelve','required|trim|xss_clean');
		$this->form_validation->set_rules('COMPLEMENTARY_ADULT_GUEST_NO','number of under twelve','required|trim|xss_clean');
		$this->form_validation->set_rules('COMPLEMENTARY_CHILD_GUEST_NO','number of under twelve','required|trim|xss_clean');
		$this->form_validation->set_rules('GUEST_ON_PAYMENT_ADULT','guest on payment','required|trim|xss_clean');
		$this->form_validation->set_rules('GUEST_ON_PAYMENT_CHILD','guest on payment under twelve','required|trim|xss_clean');
		$this->form_validation->set_rules('PRODUCT_LIST','product list','xss_clean');
		$this->form_validation->set_rules('PRICE_LIST','price list','xss_clean');
		$this->form_validation->set_rules('REMARKS','In time','trim|xss_clean');
		// $this->form_validation->set_rules('CREATED_BY','created by','required|trim|xss_clean');
		// $this->form_validation->set_rules('CREATED_DATE','created date','required|trim|xss_clean');

		if( !$this->form_validation->run() ){

			$this->load->view('airport_lounge/create_international_lounge', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('LOUNGE_ID');
		/*dd($input);*/
		
		#duplicate test
		//$this->webspice->db_field_duplicate_test("SELECT * FROM TBL_DOMESTIC_LOUNGE WHERE USER_EMAIL=?", array( $input->register_email), 'You are not allowed to enter duplicate email', 'USER_ID', $input->user_id, $data, 'user/create_user');

		#array to list
		$product_list = array_filter($input->PRODUCT_LIST);
		if(count($product_list)) {
			$product_list = implode("|", $product_list);
		}
		else {
			$product_list = "";
		}
		
		// dd($product_list);
		// $product_list = substr($product_list, 0, -1);
		
		$price_list = array_filter($input->PRICE_LIST);
		if(count($price_list)) {
			$price_list = implode("|", $price_list);
		}
		else {
			$price_list = 0;
		}

		$list_product = array_filter($input->PRODUCT_LIST);
		$unit_price = array_filter($input->unit_price);
		$quantity = array_filter($input->quantity);
		
		# remove cache
		$this->webspice->remove_cache('domestic_lounge');
		
		# update process
		// if( $input->ID ){
		// 	#update query
		// 	$sql = "
		// 	UPDATE TBL_DOMESTIC_LOUNGE SET IN_TIME=?, CLIENT_ID=?, CARD_NO=?, NAME=?, CARD_CATEGORY=?, CARD_TYPE=?, FLIGHT_INFO=?, NUMBER_OF_GUEST=?, COMPLIMENTARY_GUEST=?, BILL_AMOUNT=?, PAID_AMOUNT=?,REMARKS=?, UPDATE_DATE=?, UPDATE_BY=? WHERE ID=?";
		// 	$this->db->query($sql, array($input->IN_TIME, $input->CLIENT_ID, $input->CARD_NO, $input->NAME, $input->CARD_CATEGORY, $input->CARD_TYPE, $input->FLIGHT_INFO, $input->NUMBER_OF_GUEST, $input->COMPLIMENTARY_GUEST, $input->BILL_AMOUNT, $input->PAID_AMOUNT,$input->REMARKS, $this->webspice->now(), $this->webspice->get_user_id(), $input->ID)); 

		// 	$this->webspice->message_board('Record has been updated!');
		// 	$this->webspice->force_redirect($url_prefix.'manage_domestic_lounge');
		// 	return false;
		// }
		
		#create domestic lounge information
		$new_squence = $this->webspice->getLastInserted('TBL_AIRPORT_LOUNGE','LOUNGE_ID');
		 /*dd($new_squence+1);*/
		$sql = "
		INSERT INTO TBL_AIRPORT_LOUNGE
		(LOUNGE_ID,LOUNGE_SETTINGS_ID,HEAD_ID,IN_TIME, CLIENT_ID, CARD_NO, CLIENT_NAME, CARD_CATEGORY, CARD_TYPE,BRANCH_ID, FLIGHT_ID, NUMBER_OF_ADULT_GUEST,NUMBER_OF_UNDER_TWELVE,COMPLEMENTARY_ADULT_GUEST_NO,COMPLEMENTARY_CHILD_GUEST_NO,GUEST_ON_PAYMENT_ADULT,GUEST_ON_PAYMENT_CHILD,PRODUCT_LIST,PRICE_LIST,REMARKS, CREATED_DATE, CREATED_BY)
		VALUES
		(?, ?, ?,TO_DATE(?,'yyyy-mm-dd hh24:mi:ss'), ?, ?, ?,?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,TO_DATE(?,'yyyy-mm-dd hh24:mi:ss') , ?)";
		$result = $this->db->query($sql,
		 array($new_squence+1,$data['settings']->LOUNGE_SETTING_ID,11,$input->IN_TIME,$input->CLIENT_ID,$input->CARD_NO,$input->CLIENT_NAME,$input->CARD_CATEGORY,$input->CARD_TYPE,$input->BRANCH_ID,$input->FLIGHT_ID,$input->NUMBER_OF_ADULT_GUEST,$input->NUMBER_OF_UNDER_TWELVE,$input->COMPLEMENTARY_ADULT_GUEST_NO,$input->COMPLEMENTARY_CHILD_GUEST_NO,$input->GUEST_ON_PAYMENT_ADULT,$input->GUEST_ON_PAYMENT_CHILD,$product_list,$price_list,$input->REMARKS,$this->webspice->now(),$this->webspice->get_user_id()));

		if( count($list_product) ) {
			// $j=1;
			foreach( $list_product as $key => $val ) {
				$sql2 = "
				INSERT INTO TBL_PRODUCT_TRANSECTION
				(LOUNGE_ID,PRODUCT_ID,UNIT_PRICE,QUANTITY, PRODUCT_TOTAL)
				VALUES
				(?, ?, ?, ?, ?)";
				$result2 = $this->db->query($sql2, array($new_squence+1, $val, $unit_price[$key], $quantity[$key], ($unit_price[$key]*$quantity[$key])));

				// $j++;
			}

			if( !$result2 ) {
				$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
				$this->webspice->force_redirect($url_prefix . 'international_lounge');
				return false;
			}
		}
		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'international_lounge');
			return false;
		}
		
		$this->webspice->message_board('International lounge client information has been inserted');
		$this->webspice->force_redirect($url_prefix . 'manage_international_lounge');
		
	}

	// code for manage International lounge
	public function manage_international_lounge($data=null) {
		$url_prefix = $this->webspice->settings()->site_url_prefix;
		
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_international_lounge');
		$this->webspice->permission_verify('manage_international_lounge');

		$this->load->database();
	    $orderby = ' ORDER BY TBL_AIRPORT_LOUNGE.LOUNGE_ID DESC ';
	    $groupby = null;
	    $where = 'WHERE TBL_AIRPORT_LOUNGE.HEAD_ID=11';
	    $page_index = 0;
	    $no_of_record = 20;
	    $limit = null;
	    $filter_by = 'Last Created';
	    $data['pager'] = null;
	    $criteria = $this->uri->segment(2);
	    $key = $this->uri->segment(3);
	    // if ($criteria == 'page') {
	    // 	$page_index = (int)$key; 
	    // 	$page_index < 0 ? $page_index=0 : $page_index=$page_index;
	    // }

			$initialSQL = "
			SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME
			FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID
			";
	    
	   	# filtering records
	    if( $this->input->post('filter') ){
				$result = $this->webspice->filter_generator(
				$TableName = 'TBL_AIRPORT_LOUNGE', 
				$InputField = array(), 
				$Keyword = array('IN_TIME','CLIENT_ID','CARD_NO', 'CLIENT_NAME', 'CARD_CATEGORY', 'CARD_TYPE', 'BRANCH_ID', 'NUMBER_OF_ADULT_GUEST', 'NUMBER_OF_UNDER_TWELVE', 'COMPLEMENTARY_ADULT_GUEST_NO', 'REMARKS', 'TBL_FLIGHT_INFO.FLIGHT_NAME'),
				$AdditionalWhere = ' TBL_AIRPORT_LOUNGE.HEAD_ID=11 ',
				$DateBetween = array()
				);

				$result['where'] ? $where = $result['where'] : $where=$where;
				$result['filter'] ? $filter_by = $result['filter'] : $filter_by=$filter_by;
	   	}

	    # action area
	    switch ($criteria) {
	     	case 'print':
			case 'csv':
				// echo "Hello";
				// return false;
				if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
					$_SESSION['sql'] = $initialSQL . $where . $orderby;
					$_SESSION['filter_by'] = $filter_by;
				}
					
				$record = $this->db->query( $_SESSION['sql'] );										 		
				$data['get_record'] = $record->result();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('airport_lounge/print_international',$data);
				return false;
			break;

				case 'edit':
	          $this->webspice->edit_generator($TableName='TBL_DOMESTIC_LOUNGE', $KeyField='ID', $key, $RedirectController='airport_lounge_controller', $RedirectFunction='domestic_lounge', $PermissionName='domestic_lounge,manage_domestic_lounge', $StatusCheck=null, $Log='edit_domestic_lounge');
	          return false;
	          break;
	          
	 			case 'inactive':
	      		$this->webspice->action_executer($TableName='TBL_OPTION', $KeyField='OPTION_ID', $key, $RedirectURL='manage_option', $PermissionName='manage_option', $StatusCheck=7, $ChangeStatus=-7, $RemoveCache='option', $Log='inactive_option');
						return false;	
	          break; 

			case 'active':
					$this->webspice->action_executer($TableName='TBL_OPTION', $KeyField='OPTION_ID', $key, $RedirectURL='manage_option', $PermissionName='manage_option', $StatusCheck=-7, $ChangeStatus=7, $RemoveCache='option', $Log='active_option');
					return false;	
			break;

			case 'view_details':
				$lounge_id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$lounge = $this->db->query("SELECT * FROM TBL_AIRPORT_LOUNGE WHERE LOUNGE_ID=".$lounge_id)->row();
				$product_trns = $this->db->query("SELECT TBL_PRODUCT_TRANSECTION.*, TBL_PRODUCT.PRODUCT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_PRODUCT_TRANSECTION ON TBL_PRODUCT_TRANSECTION.LOUNGE_ID = TBL_AIRPORT_LOUNGE.LOUNGE_ID INNER JOIN TBL_PRODUCT ON TBL_PRODUCT.PRODUCT_ID = TBL_PRODUCT_TRANSECTION.PRODUCT_ID WHERE TBL_AIRPORT_LOUNGE.LOUNGE_ID=".$lounge_id)->result();

				$data['lounge'] = $lounge;
				$data['product_trns'] = $product_trns;

				// dd($data);

				$this->load->view('airport_lounge/international_details', $data);
				return false;
			break;                 
	    }
	    
	    # default
	    $sql = $initialSQL . $where . $groupby . $orderby;
	    #dd($sql);
	    # only for pager
	    // if( $criteria == 'page' ){
	    // 	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
	    // 		$sql = $sql;
	    // 	}
	    // 	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
	    // 	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
	    // 	$sql = $sql . $limit;
	    // }
	    
		# load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_option/page/', 10 );
		// }
	    
	    $_SESSION['sql'] = $sql;
	    $_SESSION['filter_by'] = $filter_by;
	    $result = $this->db->query($sql)->result();

	    // echo "<pre>";
	    // print_r($result);
	    // exit();
	  	
		$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;

		$this->load->view('airport_lounge/manage_international_lounge', $data);
	}
	public function manage_liquor_details($data=null) {
		$this->load->view('airport_lounge/manage_liquor_details', $data);
	}

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
?>