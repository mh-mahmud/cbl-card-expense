<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class merchant_controller extends CI_Controller {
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
	public function create_merchant($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_merchant');
		$this->webspice->permission_verify('create_merchant');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'MERCHANT_ID'=>null,
				'MERCHANT_NAME'=>null,
				'ACCOUNT_NO'=>null,
				'PHONE'=>null,
				'EMAIL'=>null,
				'ADDRESS'=>null
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('MERCHANT_NAME','Merchant name','required|trim|xss_clean|min_length[2]|max_length[51]');
		$this->form_validation->set_rules('ACCOUNT_NO','Account no','required|trim|xss_clean|min_length[5]|max_length[51]');
		$this->form_validation->set_rules('PHONE','Phone','required|trim|xss_clean|min_length[5]|max_length[12]');
		$this->form_validation->set_rules('EMAIL','Email','required|valid_email|trim|xss_clean|min_length[5]|max_length[51]');
		$this->form_validation->set_rules('ADDRESS','Address','required|trim|xss_clean|min_length[5]|max_length[500]');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('merchant/create_merchant', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('MERCHANT_ID');
		// dd($input);
		
		#duplicate test
		$this->webspice->db_field_duplicate_test("SELECT * FROM TBL_MERCHANT WHERE MERCHANT_NAME=?", array( $input->MERCHANT_NAME), 'You are not allowed to enter duplicate merchant name', 'MERCHANT_ID', $input->MERCHANT_ID, $data, 'merchant/create_merchant');
		
		# remove cache
		$this->webspice->remove_cache('merchant');
		
		# update process
		if( $input->MERCHANT_ID ){
			#update query
			$sql = "
			UPDATE TBL_MERCHANT SET MERCHANT_NAME=?, ACCOUNT_NO=?, PHONE=?, EMAIL=?, ADDRESS=?, UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE MERCHANT_ID=?";
			$this->db->query($sql, array($input->MERCHANT_NAME, $input->ACCOUNT_NO, $input->PHONE, $input->EMAIL, $input->ADDRESS, $this->webspice->now(), $this->webspice->get_user_id(), $input->MERCHANT_ID)); 

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_merchant');
			return false;
		}
		
		#insert process
		$new_squence = $this->webspice->getLastInserted('TBL_MERCHANT','MERCHANT_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO TBL_MERCHANT
		(MERCHANT_ID, MERCHANT_NAME, ACCOUNT_NO, PHONE, EMAIL, ADDRESS, CREATED_BY, CREATED_DATE, STATUS)
		VALUES
		(?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
		$result = $this->db->query($sql, array(($new_squence+1), $input->MERCHANT_NAME, $input->ACCOUNT_NO, $input->PHONE, $input->EMAIL, $input->ADDRESS, $this->webspice->get_user_id(), $this->webspice->now()));
		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'create_merchant');
			return false;
		}
		
		$this->webspice->message_board('Merchant information has been inserted');
		$this->webspice->force_redirect($url_prefix . 'manage_merchant');

	}

	public function manage_merchant($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_merchant');
		$this->webspice->permission_verify('manage_merchant');

		$this->load->database();
		// $orderby = ' ORDER BY TBL_OPTION.GROUP_NAME ASC, TBL_OPTION.OPTION_ID DESC';
		$orderby = ' ';
		$groupby = null;
		$where = ' ';
		$page_index = 0;
		$no_of_record = 20;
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
			SELECT TBL_MERCHANT.*
			FROM TBL_MERCHANT
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_MERCHANT', 
			$InputField = array(), 
			$Keyword = array('MERCHANT_NAME','ACCOUNT_NO','PHONE', 'EMAIL', 'ADDRESS', 'CREATED_DATE'),
			$AdditionalWhere = null,
			$DateBetween = array()
			);

			$result['where'] ? $where = $result['where'] : $where=$where;
			$result['filter'] ? $filter_by = $result['filter'] : $filter_by=$filter_by;
		}

		# action area
		switch ($criteria) {
			case 'print':
			case 'csv':
				if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
					$_SESSION['sql'] = $initialSQL . $where . $orderby;
					$_SESSION['filter_by'] = $filter_by;
				}
					
				$record = $this->db->query( $_SESSION['sql'] );										 		
				$data['get_record'] = $record->result();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('merchant/print_merchant',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='TBL_MERCHANT', $KeyField='MERCHANT_ID', $key, $RedirectController='merchant_controller', $RedirectFunction='create_merchant', $PermissionName='create_merchant,manage_merchant', $StatusCheck=null, $Log='edit_merchant');          
				return false;
			break;
			  
			case 'inactive':
				$this->webspice->action_executer($TableName='TBL_MERCHANT', $KeyField='MERCHANT_ID', $key, $RedirectURL='manage_merchant', $PermissionName='manage_merchant', $StatusCheck=7, $ChangeStatus=-7, $RemoveCache='merchant');
				return false;	
			break; 

			case 'active':
				$this->webspice->action_executer($TableName='TBL_MERCHANT', $KeyField='MERCHANT_ID', $key, $RedirectURL='manage_merchant', $PermissionName='manage_merchant', $StatusCheck=-7, $ChangeStatus=7, $RemoveCache='merchant');
				return false;	
			break;              
		}
		
		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		
		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql)->result();
		
		$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;

		// dd($data);
		
		$this->load->view('merchant/manage_merchant', $data);
	}

	public function create_merchant_bill($data=null) {
		$this->load->view('merchant/create_merchant_bill', $data);

	}
	// public function manage_merchant_bill($data=null) {
	// 	$this->load->view('merchant/manage_merchant_bill', $data);
	// }


	public function upload_merchant_bill($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'upload_merchant_bill');
		$this->webspice->permission_verify('upload_merchant_bill');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'MERCHANT_TRANS_ID'=>null,
				'MERCHANT_ID'=>null,
				'OFFER_ID'=>null,
				'UPLOAD_DATA_FILE'=>null
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('MERCHANT_ID','Merchant name','required|trim|xss_clean');
		$this->form_validation->set_rules('OFFER_ID','Offer name','required|trim|xss_clean');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('merchant/upload_merchant_bill', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('MERCHANT_TRANS_ID');
		// dd($input);
		

		if( $_FILES['UPLOAD_DATA_FILE'] ) {

			$file_name = $_FILES['UPLOAD_DATA_FILE']['name'];
			$chk_ext = explode(".", $file_name);
			if( (strtolower(end($chk_ext)) !== "csv") ) {
				$this->webspice->message_board("Your file type must be in csv format");
				$this->load->view('merchant/upload_merchant_bill', $data);
				return false;
			}
			
			$fname = $_FILES['UPLOAD_DATA_FILE']['tmp_name'];
			$handle = fopen($fname, "r");
			$my_data = array();
			while ( ($up_data = fgetcsv($handle, 1000, ",")) !== FALSE ) {
				$my_data[] = $up_data;
			}
			fclose($handle);

			// get offer data
			$offer_data = $this->db->query("SELECT * FROM TBL_MERCHANT_OFFER WHERE OFFER_ID='".$input->OFFER_ID."' AND MERCHANT_ID=".$input->MERCHANT_ID)->row();
			// dd($offer_data);
			$offer_start = $offer_data->OFFER_START;
			$offer_end = $offer_data->OFFER_END;
			$offer_name = $offer_data->OFFER_NAME;
			$share_of_bank = $offer_data->SHARE_OF_BANK;
			$share_of_merchant = $offer_data->SHARE_OF_MERCHANT;

			// dd($offer_data);

			// if( $head_type == 'fixed' || $head_type == 'variable' ) :
				if( count($my_data[0]) != 5 ) {
					$this->webspice->message_board("Wrong format. your file must contain client id, card number, amount, offer name and date column");
					$this->load->view('merchant/upload_merchant_bill', $data);
					return false;
				}
				
				unset($my_data[0]);

				// $xml_data = array();
				// dd($my_data);
				$xml_data = array();
				foreach( $my_data as $x_data ) {
					if(!$this->webspice->get_cust_info($x_data[0], $x_data[1])) {
						dd("Wrong data");
					}
					else {
						$xml_data[] = $this->webspice->get_cust_info($x_data[0], $x_data[1]);
					}
				}
				
				$count_my_data = count($my_data);
				for($i=1; $i<=$count_my_data; $i++) {
					array_push($my_data[$i], $xml_data[$i-1]);
				}
				// dd($my_data);

				#insert process
				$new_squence = $this->webspice->getLastInserted('TBL_MERCHANT_TRANSECTION','MERCHANT_TRANS_ID');
				$j=1;
				foreach( $my_data as $data_x ) :
				$sql = "
				INSERT INTO TBL_MERCHANT_TRANSECTION
				(MERCHANT_TRANS_ID, MERCHANT_ID, OFFER_ID, CARD_HOLDER_NAME, CLIENT_ID, CARD_NO, AMOUNT, SHARE_OF_BANK, SHARE_OF_MERCHANT, BRANCH_ID, CREATED_BY, CREATED_DATE, STATUS)
				VALUES
				(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'dd-mm-yyyy'), -7)";
				$result = $this->db->query($sql, array(($new_squence+$j), $input->MERCHANT_ID, $input->OFFER_ID, $data_x[5]['customer_name'], $data_x[5]['client_id'], $data_x[5]['card_no'], $data_x[2], (($data_x[2]*$share_of_bank)/100), (($data_x[2]*$share_of_merchant)/100), $data_x[5]['branch_id'], $this->webspice->get_user_id(), $data_x[4]));

				$j++;
				endforeach;


			if( !$result ){
				$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
				$this->webspice->force_redirect($url_prefix . 'upload_merchant_bill');
				return false;
			}
			
			$this->webspice->message_board('CSV uploaded successfully');
			$this->webspice->force_redirect($url_prefix . 'manage_merchant_bill/upload_all_data/'.$this->webspice->encrypt_decrypt($input->OFFER_ID, 'encrypt') . '/'.$this->webspice->encrypt_decrypt($input->MERCHANT_ID, 'encrypt'));
			// $this->webspice->force_redirect($url_prefix . 'upload_merchant_bill');
		}
	}

	public function manage_merchant_bill($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_merchant_bill');
		$this->webspice->permission_verify('manage_merchant_bill');

		$this->load->database();
		$orderby = ' ';
		$groupby = null;
		$where = ' WHERE TBL_MERCHANT_TRANSECTION.STATUS = 7';
		// $where = ' ';
		$page_index = 0;
		$no_of_record = 20;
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
			SELECT TBL_MERCHANT_TRANSECTION.*, TBL_MERCHANT.MERCHANT_NAME, TBL_MERCHANT_OFFER.OFFER_NAME FROM TBL_MERCHANT_TRANSECTION INNER JOIN TBL_MERCHANT ON TBL_MERCHANT_TRANSECTION.MERCHANT_ID = TBL_MERCHANT.MERCHANT_ID INNER JOIN TBL_MERCHANT_OFFER ON TBL_MERCHANT_TRANSECTION.OFFER_ID = TBL_MERCHANT_OFFER.OFFER_ID
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_MERCHANT_TRANSECTION', 
			$InputField = array('MERCHANT_ID'), 
			$Keyword = array('TBL_MERCHANT.MERCHANT_NAME', 'TBL_MERCHANT_OFFER.OFFER_NAME', 'CARD_HOLDER_NAME', 'CLIENT_ID', 'CARD_NO', 'AMOUNT', 'SHARE_OF_BANK', 'SHARE_OF_MERCHANT', 'BRANCH_ID', 'CREATED_DATE'),
			$AdditionalWhere = null,
			$DateBetween = array()
			);

			$result['where'] ? $where = $result['where'] : $where=$where;
			$result['filter'] ? $filter_by = $result['filter'] : $filter_by=$filter_by;
		}

		# action area
		switch ($criteria) {
			case 'print':
			case 'csv':
				if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
					$_SESSION['sql'] = $initialSQL . $where . $orderby;
					$_SESSION['filter_by'] = $filter_by;
				}
					
				$record = $this->db->query( $_SESSION['sql'] );										 		
				$data['get_record'] = $record->result();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('merchant/print_merchant_bill',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='TBL_HEAD', $KeyField='HEAD_ID', $key, $RedirectController='master_data_controller', $RedirectFunction='create_head', $PermissionName='create_head,manage_head', $StatusCheck=null, $Log='edit_head');          
				return false;
			break;
			  
			case 'inactive':
				$this->webspice->action_executer($TableName='TBL_HEAD', $KeyField='HEAD_ID', $key, $RedirectURL='manage_head', $PermissionName='manage_head', $StatusCheck=7, $ChangeStatus=-7);
				return false;	
			break;

			case 'active':
				$this->webspice->action_executer($TableName='TBL_HEAD', $KeyField='HEAD_ID', $key, $RedirectURL='manage_head', $PermissionName='manage_head', $StatusCheck=-7, $ChangeStatus=7);
				return false;	
			break;

			case 'upload_all_data':
				$offer_id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$merchant_id = $this->webspice->encrypt_decrypt($this->uri->segment(4), 'decrypt');

				$sql = $this->db->query("SELECT * FROM TBL_MERCHANT_TRANSECTION WHERE OFFER_ID='".$offer_id."' AND STATUS = -7");
				$result = $sql->result();
				$data['get_record'] = $result;
				$data['offer_id'] = $offer_id;
				$data['merchant_id'] = $merchant_id;

				// dd($data);
				$this->load->view('merchant/upload_data', $data);
				return false;
			break;

			case 'approved':
				$id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$ids = explode("|", $id);
				// dd($ids);
				$count_id = count($ids);

				foreach( $ids as $key => $val ) {
					// echo $key . ' - ' . $val . '<br />';
					$result = $this->db->query("UPDATE TBL_MERCHANT_TRANSECTION SET STATUS = 7 WHERE MERCHANT_TRANS_ID=".$val);
				}
				if( $result ) {
					$this->webspice->message_board('Data approved & successfully uploaded');
					$this->webspice->force_redirect($url_prefix . 'manage_merchant_bill');
				}
				return false;
			break;
			case 'cancel':
				$id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$ids = explode("|", $id);
				// dd($ids);
				$count_id = count($ids);

				foreach( $ids as $key => $val ) {
					// echo $key . ' - ' . $val . '<br />';
					$result = $this->db->query("DELETE TBL_MERCHANT_TRANSECTION WHERE MERCHANT_TRANS_ID=".$val);
				}
				if( $result ) {
					$this->webspice->message_board('Data removed successfully');
					$this->webspice->force_redirect($url_prefix . 'manage_merchant_bill');
				}
				return false;
			break;         
		}
		
		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		
		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql)->result();

		// dd($result);
		
		$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;

		// $this->load->view('master_data/manage_head', $data);

		$this->load->view('merchant/manage_merchant_bill', $data);

	}

	public function create_merchant_offer($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_merchant_offer');
		$this->webspice->permission_verify('create_merchant_offer');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'OFFER_ID'=>null,
				'MERCHANT_ID'=>null,
				'OFFER_START'=>null,
				'OFFER_END'=>null,
				'OFFER_NAME'=>null,
				'OFFER_DETAILS'=>null,
				'SHARE_OF_BANK'=>null,
				'SHARE_OF_MERCHANT'=>null
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('MERCHANT_ID','Merchant name','required|trim|xss_clean');
		$this->form_validation->set_rules('OFFER_START','Offer start date','required|trim|xss_clean');
		$this->form_validation->set_rules('OFFER_END','Offer end date','required|trim|xss_clean');
		$this->form_validation->set_rules('OFFER_NAME','Offer name','required|trim|xss_clean|min_length[5]|max_length[101]');
		$this->form_validation->set_rules('OFFER_DETAILS','Offer details','required|trim|xss_clean|min_length[10]|max_length[500]');
		$this->form_validation->set_rules('SHARE_OF_BANK','Share of bank','required|trim|xss_clean|max_length[4]');
		$this->form_validation->set_rules('SHARE_OF_MERCHANT','Share of merchant','required|trim|xss_clean|max_length[4]');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('merchant/create_merchant_offer', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('OFFER_ID');
		// dd($input);

		// share checking
		$bank_offr = $input->SHARE_OF_BANK;
		$mert_offr = $input->SHARE_OF_MERCHANT;
		$totl_offr = $bank_offr+$mert_offr;

		if($totl_offr > 100 || $totl_offr == 0) {
			$this->webspice->message_board("Share of city bank and share of merchant amount must be less than 100 and not be 0");
			$this->load->view('merchant/create_merchant_offer', $data);
			return FALSE;
		}

		// date checking
		$offr_str = strtotime($input->OFFER_START);
		$offr_end = strtotime($input->OFFER_END);

		// dd($offr_str . ' ' . $offr_end . ' diff ' . ($offr_end-$offr_str));

		if( $offr_end < $offr_str ) {
			$this->webspice->message_board("start date can not be greater than end date");
			$this->load->view('merchant/create_merchant_offer', $data);
			return FALSE;
		}
		
		#duplicate test
		$this->webspice->db_field_duplicate_test("SELECT * FROM TBL_MERCHANT_OFFER WHERE MERCHANT_ID=? AND OFFER_NAME=?", array( $input->MERCHANT_ID, $input->OFFER_NAME), 'You are not allowed to enter duplicate offer', 'OFFER_ID', $input->OFFER_ID, $data, 'merchant/create_merchant_offer');
		
		# remove cache
		$this->webspice->remove_cache('create_merchant_offer');
		
		# update process
		if( $input->OFFER_ID ){
			#update query
			$sql = "
			UPDATE TBL_MERCHANT_OFFER SET MERCHANT_ID=?, OFFER_START=?, OFFER_END=?, OFFER_NAME=?, OFFER_DETAILS=?, SHARE_OF_BANK=?, SHARE_OF_MERCHANT=?, UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE OFFER_ID=?";
			$this->db->query($sql, array($input->MERCHANT_ID, $input->OFFER_START, $input->OFFER_END, $input->OFFER_NAME, $input->OFFER_DETAILS, $input->SHARE_OF_BANK, $input->SHARE_OF_MERCHANT, $this->webspice->now(), $this->webspice->get_user_id(), $input->OFFER_ID)); 

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_merchant_offer');
			return false;
		}
		
		#insert process
		$new_squence = $this->webspice->getLastInserted('TBL_MERCHANT_OFFER','OFFER_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO TBL_MERCHANT_OFFER
		(OFFER_ID, MERCHANT_ID, OFFER_START, OFFER_END, OFFER_NAME, OFFER_DETAILS, SHARE_OF_BANK, SHARE_OF_MERCHANT, CREATED_BY, CREATED_DATE, STATUS)
		VALUES
		(?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
		$result = $this->db->query($sql, array(($new_squence+1), $input->MERCHANT_ID, $input->OFFER_START, $input->OFFER_END, $input->OFFER_NAME, $input->OFFER_DETAILS, $input->SHARE_OF_BANK, $input->SHARE_OF_MERCHANT, $this->webspice->get_user_id(), $this->webspice->now()));
		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'create_merchant_offer');
			return false;
		}
		
		$this->webspice->message_board('Merchant offer has been inserted');
		$this->webspice->force_redirect($url_prefix . 'manage_merchant_offer');

	}

	public function manage_merchant_offer() {
		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_merchant_offer');
		$this->webspice->permission_verify('manage_merchant_offer');

		$this->load->database();
		// $orderby = ' ORDER BY TBL_OPTION.GROUP_NAME ASC, TBL_OPTION.OPTION_ID DESC';
		$orderby = ' ';
		$groupby = null;
		$where = ' ';
		$page_index = 0;
		$no_of_record = 20;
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
			SELECT TBL_MERCHANT_OFFER.*, TBL_MERCHANT.MERCHANT_NAME
			FROM TBL_MERCHANT_OFFER INNER JOIN TBL_MERCHANT ON TBL_MERCHANT_OFFER.MERCHANT_ID = TBL_MERCHANT.MERCHANT_ID
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_MERCHANT_OFFER', 
			$InputField = array('MERCHANT_ID'), 
			$Keyword = array('OFFER_START', 'TBL_MERCHANT.MERCHANT_NAME', 'OFFER_END','OFFER_NAME', 'OFFER_DETAILS', 'SHARE_OF_BANK', 'SHARE_OF_MERCHANT', 'CREATED_DATE'),
			$AdditionalWhere = null,
			$DateBetween = array()
			);

			$result['where'] ? $where = $result['where'] : $where=$where;
			$result['filter'] ? $filter_by = $result['filter'] : $filter_by=$filter_by;
		}

		# action area
		switch ($criteria) {
			case 'print':
			case 'csv':
				if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
					$_SESSION['sql'] = $initialSQL . $where . $orderby;
					$_SESSION['filter_by'] = $filter_by;
				}
					
				$record = $this->db->query( $_SESSION['sql'] );										 		
				$data['get_record'] = $record->result();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('merchant/print_merchant_offer',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='TBL_MERCHANT_OFFER', $KeyField='OFFER_ID', $key, $RedirectController='merchant_controller', $RedirectFunction='create_merchant_offer', $PermissionName='create_merchant_offer,manage_merchant_offer', $StatusCheck=null, $Log='edit_merchant_offer');          
				return false;
			break;
			  
			case 'inactive':
				$this->webspice->action_executer($TableName='TBL_MERCHANT_OFFER', $KeyField='OFFER_ID', $key, $RedirectURL='manage_merchant_offer', $PermissionName='manage_merchant_offer', $StatusCheck=7, $ChangeStatus=-7);
				return false;	
			break; 

			case 'active':
				$this->webspice->action_executer($TableName='TBL_MERCHANT_OFFER', $KeyField='OFFER_ID', $key, $RedirectURL='manage_merchant_offer', $PermissionName='manage_merchant_offer', $StatusCheck=-7, $ChangeStatus=7);
				return false;	
			break;              
		}
		
		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		
		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql)->result();
		
		$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;

		// dd($data);
		
		$this->load->view('merchant/manage_merchant_offer', $data);
	}

	public function get_offerlist_by_merchant_id()
	{
		$merchant_id = $this->input->post('merchant_id');
		$select_sql= "SELECT TBL_MERCHANT_OFFER .* FROM TBL_MERCHANT_OFFER WHERE TBL_MERCHANT_OFFER.MERCHANT_ID=?";
		$offer_lists = $this->db->query($select_sql,array($merchant_id))->result();

		$option_menu ='<option value="">--Select One--</option>';
		if(	$offer_lists	)
		{
			foreach($offer_lists as $list)
			{
				$option_menu.='<option value='.$list->OFFER_ID.'>'.$list->OFFER_NAME.'</option>';
			}

			echo $option_menu;
			exit;

		}
		
		echo $option_menu;
		exit;
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
?>