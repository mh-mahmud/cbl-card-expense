<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class master_data_controller extends CI_Controller {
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

	
	// code for Create Head
	public function create_head($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_cost_center');
		$this->webspice->permission_verify('create_cost_center');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'HEAD_ID'=>null,
				'COST_CENTER_ID'=>null,
				'HEAD_TITLE'=>null,
				'NATURE'=>null 
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('COST_CENTER_ID','Cost center ID','required|trim|xss_clean');
		$this->form_validation->set_rules('HEAD_TITLE','Head title','required|trim|xss_clean');
		$this->form_validation->set_rules('NATURE','Nature','required|trim|xss_clean');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('master_data/create_head', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('HEAD_ID');
		// dd($input);
		
		#duplicate test
		// $this->webspice->db_field_duplicate_test("SELECT * FROM COST_CENTER WHERE COST_CENTER_NAME=? AND COST_CENTER_CODE=?", array( $input->COST_CENTER_NAME, $input->COST_CENTER_CODE), 'You are not allowed to enter duplicate cost center', 'COST_CENTER_ID', $input->COST_CENTER_ID, $data, 'master_data/create_cost_center');
		
		# remove cache
		$this->webspice->remove_cache('create_cost_center');
		
		# update process
		if( $input->HEAD_ID ){
			#update query
			$sql = "
			UPDATE TBL_HEAD SET COST_CENTER_ID=?, HEAD_TITLE=?, NATURE=?, UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE HEAD_ID=?";
			$this->db->query($sql, array($input->COST_CENTER_ID, $input->HEAD_TITLE, $input->NATURE, $this->webspice->now(), $this->webspice->get_user_id(), $input->HEAD_ID)); 

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_head');
			return false;
		}
		
		#insert process
		$new_squence = $this->webspice->getLastInserted('TBL_HEAD','HEAD_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO TBL_HEAD
		(HEAD_ID, COST_CENTER_ID, HEAD_TITLE, NATURE, CREATED_BY, CREATED_DATE, STATUS)
		VALUES
		(?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
		$result = $this->db->query($sql, array(($new_squence+1), $input->COST_CENTER_ID, $input->HEAD_TITLE, $input->NATURE, $this->webspice->get_user_id(), $this->webspice->now()));
		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'create_cost_center');
			return false;
		}
		
		$this->webspice->message_board('Head information has been inserted');
		$this->webspice->force_redirect($url_prefix . 'manage_head');
	}

	// code for manage Head
	public function manage_head($data=null) {
		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_head');
		$this->webspice->permission_verify('manage_head');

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
			SELECT TBL_HEAD.*, COST_CENTER.COST_CENTER_NAME
			FROM TBL_HEAD INNER JOIN COST_CENTER ON TBL_HEAD.COST_CENTER_ID = COST_CENTER.COST_CENTER_ID
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_HEAD', 
			$InputField = array(), 
			$Keyword = array('NATURE','COST_CENTER.COST_CENTER_NAME','HEAD_TITLE'),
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

				$this->load->view('master_data/print_head',$data);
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

			case 'preview':
				$this->load->view('master_data/create_head_2');
			break;                
		}
		
		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		
		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql)->result();
		
		$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;

		$this->load->view('master_data/manage_head', $data);
	}

	// code for Create Cost Center
	public function create_cost_center($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_cost_center');
		$this->webspice->permission_verify('create_cost_center');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
			'COST_CENTER_ID'=>null,
			'COST_CENTER_CODE'=>null,
			'COST_CENTER_NAME'=>null,  
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('COST_CENTER_CODE','cost center code','required|trim|xss_clean');
		$this->form_validation->set_rules('COST_CENTER_NAME','cost center code','required|trim|xss_clean');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('master_data/create_cost_center', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('COST_CENTER_ID');
		// dd($input);
		
		#duplicate test
		$this->webspice->db_field_duplicate_test("SELECT * FROM COST_CENTER WHERE COST_CENTER_NAME=? AND COST_CENTER_CODE=?", array( $input->COST_CENTER_NAME, $input->COST_CENTER_CODE), 'You are not allowed to enter duplicate cost center', 'COST_CENTER_ID', $input->COST_CENTER_ID, $data, 'master_data/create_cost_center');
		
		# remove cache
		$this->webspice->remove_cache('create_cost_center');
		
		# update process
		if( $input->COST_CENTER_ID ){
			#update query
			$sql = "
			UPDATE COST_CENTER SET COST_CENTER_CODE=?, COST_CENTER_NAME=?,UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE COST_CENTER_ID=?";
			$this->db->query($sql, array($input->COST_CENTER_CODE, $input->COST_CENTER_NAME,  $this->webspice->now(), $this->webspice->get_user_id(), $input->COST_CENTER_ID)); 

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_cost_center');
			return false;
		}
		
		#create domestic lounge information
		$new_squence = $this->webspice->getLastInserted('COST_CENTER','COST_CENTER_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO COST_CENTER
		(COST_CENTER_ID, COST_CENTER_CODE, COST_CENTER_NAME, CREATED_BY, CREATED_DATE, STATUS)
		VALUES
		(?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
		$result = $this->db->query($sql, array(($new_squence+1), $input->COST_CENTER_CODE, $input->COST_CENTER_NAME,$this->webspice->get_user_id(), $this->webspice->now()));
		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'create_cost_center');
			return false;
		}
		
		$this->webspice->message_board('Cost Center information has been inserted');
		$this->webspice->force_redirect($url_prefix . 'manage_cost_center');	
	}

	// code for Manage Cost Center
	public function manage_cost_center($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_cost_center');
		$this->webspice->permission_verify('manage_cost_center');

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
			SELECT COST_CENTER.*
			FROM COST_CENTER
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'COST_CENTER', 
			$InputField = array(), 
			$Keyword = array('COST_CENTER_NAME','CREATED_DATE','UPDATED_DATE', 'COST_CENTER_CODE'),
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

				$this->load->view('master_data/print_cost_center',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='COST_CENTER', $KeyField='COST_CENTER_ID', $key, $RedirectController='master_data_controller', $RedirectFunction='create_cost_center', $PermissionName='create_cost_center,manage_cost_center', $StatusCheck=null, $Log='edit_cost_center');          
				return false;
			break;
			  
			case 'inactive':
				$this->webspice->action_executer($TableName='COST_CENTER', $KeyField='COST_CENTER_ID', $key, $RedirectURL='manage_cost_center', $PermissionName='manage_cost_center', $StatusCheck=7, $ChangeStatus=-7);
				return false;	
			break; 

			case 'active':
				$this->webspice->action_executer($TableName='COST_CENTER', $KeyField='COST_CENTER_ID', $key, $RedirectURL='manage_cost_center', $PermissionName='manage_cost_center', $StatusCheck=-7, $ChangeStatus=7);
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

		$this->load->view('master_data/manage_cost_center', $data);
	}

	// code for Create Distribution
	public function create_distribution($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_distribution');
		$this->webspice->permission_verify('create_distribution');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
			'ID'=>null,
			'HEAD_ID'=>null,
			'TYPE'=>null,
			'COST_CENTER_HAED_ID'=>null,  
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('HEAD_ID','Head name','required|trim|xss_clean');
		$this->form_validation->set_rules('TYPE','Type','required|trim|xss_clean');
		$this->form_validation->set_rules('COST_CENTER_HAED_ID','Share of head','required|xss_clean');

		if( !$this->form_validation->run() ){
			$this->load->view('master_data/create_distribution', $data);
			return FALSE;
		}

		# get input post
		$input = $this->webspice->get_input('ID');
		// dd($input);
		
		if(array_sum($input->HEAD_PERCENTAGE) != 100) {
			$data['array_sum_fault'] = "<b>Warning:</b> Share of head percentage sum must be 100";
			$this->load->view('master_data/create_distribution', $data);
			return FALSE;
		}
		
		#duplicate test
		//$this->webspice->db_field_duplicate_test("SELECT * FROM COST_CENTER WHERE COST_CENTER_NAME=? AND COST_CENTER_CODE=?", array( $input->COST_CENTER_NAME, $input->COST_CENTER_CODE), 'You are not allowed to enter duplicate cost center', 'COST_CENTER_HAED_ID', $input->COST_CENTER_HAED_ID, $data, 'master_data/create_cost_center');
		
		# remove cache
		$this->webspice->remove_cache('create_distribution');
		
		# update process
		if( $input->ID ){
			#update query
			$sql = "
			UPDATE COST_CENTER SET COST_CENTER_CODE=?, COST_CENTER_NAME=?,UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE COST_CENTER_HAED_ID=?";
			$this->db->query($sql, array($input->COST_CENTER_CODE, $input->COST_CENTER_NAME,  $this->webspice->now(), $this->webspice->get_user_id(), $input->COST_CENTER_HAED_ID)); 

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_cost_center');
			return false;
		}
		//INSERT PROCESS
		if( $input->TYPE == 'na' ) {
			$cost_center_head = array_filter($input->COST_CENTER_HAED_ID);
			$head_percentage = array_filter($input->HEAD_PERCENTAGE);
			$loop = count($cost_center_head);
			for($i=0; $i<$loop; $i++) {
				$new_squence = $this->webspice->getLastInserted('TBL_DISTRIBUTION','ID');

				$sql = "
				INSERT INTO TBL_DISTRIBUTION
				(ID, HEAD_ID, TYPE, SUBHEAD, HEAD_MODE, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
				VALUES
				(?, ?, ?, ?, 'share', ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
				$result = $this->db->query($sql, array(($new_squence+1), $input->HEAD_ID, $input->TYPE, $cost_center_head[$i], $head_percentage[$i], $this->webspice->get_user_id(), $this->webspice->now()));

			}
			if( !$result ){
				$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
				$this->webspice->force_redirect($url_prefix . 'create_distribution');
				return false;
			}
			
			$this->webspice->message_board('Distribution information has been inserted');
			$this->webspice->force_redirect($url_prefix . 'manage_distribution');

			return false;
		}
		else if( $input->TYPE == 'fixed' ) {
			$new_squence = $this->webspice->getLastInserted('TBL_DISTRIBUTION','ID');
			
			$sql = "
			INSERT INTO TBL_DISTRIBUTION
			(ID, HEAD_ID, TYPE,SUBHEAD,HEAD_MODE, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
			VALUES
			(?, ?, ?,?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
			$result = $this->db->query($sql, array(($new_squence+1), $input->HEAD_ID, $input->TYPE,0,fixed, $input->AMOUNT, $this->webspice->get_user_id(), $this->webspice->now()));

			if( $result ) {
				$cost_center_head = array_filter($input->COST_CENTER_HAED_ID);
				$head_percentage = array_filter($input->HEAD_PERCENTAGE);
				$loop = count($cost_center_head);
				for($i=0; $i<$loop; $i++) {
					$new_squence2 = $this->webspice->getLastInserted('TBL_DISTRIBUTION','ID');

					$sql2 = "
					INSERT INTO TBL_DISTRIBUTION
					(ID, HEAD_ID, TYPE, SUBHEAD, HEAD_MODE, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
					VALUES
					(?, ?, ?, ?, 'share', ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
					$result2 = $this->db->query($sql2, array(($new_squence2+1), $input->HEAD_ID, $input->TYPE, $cost_center_head[$i], $head_percentage[$i], $this->webspice->get_user_id(), $this->webspice->now()));

				}
				if( !$result2 ){
					$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
					$this->webspice->force_redirect($url_prefix . 'create_distribution');
					return false;
				}
				
				$this->webspice->message_board('Distribution information has been inserted');
				$this->webspice->force_redirect($url_prefix . 'manage_distribution');

			}

			return false;
		}
		else if( $input->TYPE == 'variable' ) {

			$subhead = array_values(array_filter($input->SUBHEAD));
			$sub_head_value = array_values(array_filter($input->SUB_HEAD_VALUE));

			$loop = count($subhead);
			for($i=0; $i<$loop; $i++) {
				if( $subhead[$i] ) {
					$new_squence = $this->webspice->getLastInserted('TBL_DISTRIBUTION','ID');

					$sql = "
					INSERT INTO TBL_DISTRIBUTION
					(ID, HEAD_ID, TYPE,SUBHEAD,SUBHEAD_TITLE,HEAD_MODE, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
					VALUES
					(?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
					$result = $this->db->query($sql, array(($new_squence+1), $input->HEAD_ID, $input->TYPE,0, $subhead[$i],"variable", $sub_head_value[$i], $this->webspice->get_user_id(), $this->webspice->now()));
				}
			}

			// if( $result == true ) {
				$cost_center_head = array_values(array_filter($input->COST_CENTER_HAED_ID));
				$head_percentage = array_values(array_filter($input->HEAD_PERCENTAGE));
				$loop2 = count($cost_center_head);
				for($j=0; $j<$loop2; $j++) {
					$new_squence2 = $this->webspice->getLastInserted('TBL_DISTRIBUTION','ID');

					$sql2 = "
					INSERT INTO TBL_DISTRIBUTION
					(ID, HEAD_ID, TYPE, SUBHEAD, HEAD_MODE, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
					VALUES
					(?, ?, ?, ?, 'share', ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
					$result2 = $this->db->query($sql2, array(($new_squence2+1), $input->HEAD_ID, $input->TYPE, $cost_center_head[$j], $head_percentage[$j], $this->webspice->get_user_id(), $this->webspice->now()));

				}
				if( !$result2 ){
					$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
					$this->webspice->force_redirect($url_prefix . 'create_distribution');
					return false;
				}
				
				$this->webspice->message_board('Distribution information has been inserted');
				$this->webspice->force_redirect($url_prefix . 'manage_distribution');

			// }

			return false;
		}

	}

	// code for Manage Distribution
	public function manage_distribution($data=null) {
		
		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_distribution');
		$this->webspice->permission_verify('manage_distribution');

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
  			SELECT DISTINCT TBL_DISTRIBUTION.HEAD_ID, TBL_HEAD.HEAD_TITLE, TBL_DISTRIBUTION.TYPE, TBL_DISTRIBUTION.CREATED_BY, TBL_DISTRIBUTION.STATUS FROM TBL_DISTRIBUTION INNER JOIN TBL_HEAD ON TBL_HEAD.HEAD_ID=TBL_DISTRIBUTION.HEAD_ID";

		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_DISTRIBUTION', 
			$InputField = array(), 
			$Keyword = array('TBL_HEAD.HEAD_TITLE', 'TBL_DISTRIBUTION.TYPE'),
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

				$this->load->view('master_data/print_distribution',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='COST_CENTER', $KeyField='COST_CENTER_ID', $key, $RedirectController='master_data_controller', $RedirectFunction='create_cost_center', $PermissionName='create_cost_center,manage_cost_center', $StatusCheck=null, $Log='edit_cost_center');          
				return false;
			break;
			  
			case 'inactive':
				$this->webspice->action_executer($TableName='TBL_DISTRIBUTION', $KeyField='HEAD_ID', $key, $RedirectURL='manage_distribution', $PermissionName='manage_distribution', $StatusCheck=7, $ChangeStatus=-7);
				return false;	
			break; 

			case 'active':
				$this->webspice->action_executer($TableName='TBL_DISTRIBUTION', $KeyField='HEAD_ID', $key, $RedirectURL='manage_distribution', $PermissionName='manage_distribution', $StatusCheck=-7, $ChangeStatus=7);
				return false;
			break;

			case 'details':
				$head_id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				/*echo $head_id;
				return false;*/
				
				$sql = "SELECT TBL_DISTRIBUTION.*,
				            TBL_HEAD.HEAD_TITLE,
				            TBL_SHARE_CENTER.SHARE_CENTER_NAME
				            FROM TBL_DISTRIBUTION 
				            LEFT JOIN TBL_HEAD ON TBL_DISTRIBUTION.HEAD_ID = TBL_HEAD.HEAD_ID
				            LEFT JOIN TBL_SHARE_CENTER ON TO_NUMBER(TBL_DISTRIBUTION.SUBHEAD) = TO_NUMBER(TBL_SHARE_CENTER.SHARE_CENTER_ID)
				            WHERE TBL_DISTRIBUTION.HEAD_ID =".$head_id;
				$result = $this->db->query($sql)->result();
				$data['get_record'] = $result;
				$this->load->view('master_data/manage_distribution_view', $data);
				/*echo "<pre>";
				print_r($data);*/

				return false;
			break;              
		}
		
		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		
		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql)->result();

		/*ECHO "<PRE>";
		PRINT_R($result);
		EXIT();*/
		
		$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;

		$this->load->view('master_data/manage_distribution', $data);

	}


	// code for product
	public function create_product($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_product');
		$this->webspice->permission_verify('create_product');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'PRODUCT_ID'=>null,
				'LOUNGE_TYPE'=>null,
				'PRODUCT_NAME'=>null,
				'UNIT_COST'=>null
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('LOUNGE_TYPE','Lounge name','required|trim|xss_clean');
		$this->form_validation->set_rules('PRODUCT_NAME','Product name','required|trim|xss_clean');
		$this->form_validation->set_rules('UNIT_COST','Unit cost','required|trim|xss_clean');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('master_data/create_product', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('PRODUCT_ID');
		// dd($input);
		
		#duplicate test
		$this->webspice->db_field_duplicate_test("SELECT * FROM TBL_PRODUCT WHERE PRODUCT_NAME=?", array( $input->PRODUCT_NAME), 'You are not allowed to enter duplicate cost center', 'PRODUCT_ID', $input->PRODUCT_ID, $data, 'master_data/create_product');
		
		# remove cache
		$this->webspice->remove_cache('create_product');
		
		# update process
		if( $input->PRODUCT_ID ){
			#update query
			$sql = "
			UPDATE TBL_PRODUCT SET LOUNGE_TYPE=?, PRODUCT_NAME=?, UNIT_COST=?, UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE PRODUCT_ID=?";
			$this->db->query($sql, array($input->LOUNGE_TYPE, $input->PRODUCT_NAME, $input->UNIT_COST, $this->webspice->now(), $this->webspice->get_user_id(), $input->PRODUCT_ID)); 

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_products');
			return false;
		}
		
		#insert process
		$new_squence = $this->webspice->getLastInserted('TBL_PRODUCT','PRODUCT_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO TBL_PRODUCT
		(PRODUCT_ID, LOUNGE_TYPE, PRODUCT_NAME, UNIT_COST, CREATED_BY, CREATED_DATE, STATUS)
		VALUES
		(?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
		$result = $this->db->query($sql, array(($new_squence+1), $input->LOUNGE_TYPE, $input->PRODUCT_NAME, $input->UNIT_COST, $this->webspice->get_user_id(), $this->webspice->now()));
		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'create_product');
			return false;
		}
		
		$this->webspice->message_board('Product has been inserted successfully');
		$this->webspice->force_redirect($url_prefix . 'manage_products');

	}
	public function manage_products($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_products');
		$this->webspice->permission_verify('manage_products');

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
			SELECT TBL_PRODUCT.*, TBL_HEAD.HEAD_TITLE
			FROM TBL_PRODUCT INNER JOIN TBL_HEAD ON TBL_HEAD.HEAD_ID = TBL_PRODUCT.LOUNGE_TYPE
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_PRODUCT', 
			$InputField = array(), 
			$Keyword = array('PRODUCT_NAME','UNIT_COST','TBL_HEAD.HEAD_TITLE'),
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

				$this->load->view('master_data/print_product',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='TBL_PRODUCT', $KeyField='PRODUCT_ID', $key, $RedirectController='master_data_controller', $RedirectFunction='create_product', $PermissionName='create_product,manage_products', $StatusCheck=null, $Log='edit_product');          
				return false;
			break;
			  
			case 'inactive':
				$this->webspice->action_executer($TableName='TBL_PRODUCT', $KeyField='PRODUCT_ID', $key, $RedirectURL='manage_products', $PermissionName='manage_products', $StatusCheck=7, $ChangeStatus=-7);
				return false;	
			break; 

			case 'active':
				$this->webspice->action_executer($TableName='TBL_PRODUCT', $KeyField='PRODUCT_ID', $key, $RedirectURL='manage_products', $PermissionName='manage_products', $StatusCheck=-7, $ChangeStatus=7);
				return false;	
			break;

			case 'preview':
				$this->load->view('master_data/create_head_2');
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

		$this->load->view('master_data/manage_products', $data);

	}


	// code for create flight info
	public function create_flight_info($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_flight_info');
		$this->webspice->permission_verify('create_flight_info');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'FLIGHT_ID'=>null,
				'FLIGHT_CODE'=>null,
				'FLIGHT_NAME'=>null
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('FLIGHT_CODE','Flight code','required|trim|xss_clean');
		$this->form_validation->set_rules('FLIGHT_NAME','Flight name','required|trim|xss_clean');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('master_data/create_flight_info', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('FLIGHT_ID');
		// dd($input);
		
		#duplicate test
		$this->webspice->db_field_duplicate_test("SELECT * FROM TBL_FLIGHT_INFO WHERE FLIGHT_NAME=? AND FLIGHT_CODE=?", array( $input->FLIGHT_NAME, $input->FLIGHT_CODE), 'You are not allowed to enter duplicate flight info', 'FLIGHT_ID', $input->FLIGHT_ID, $data, 'master_data/create_flight_info');
		
		# remove cache
		$this->webspice->remove_cache('create_flight_info');
		
		# update process
		if( $input->FLIGHT_ID ){
			#update query
			$sql = "
			UPDATE TBL_FLIGHT_INFO SET FLIGHT_CODE=?, FLIGHT_NAME=?, UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE FLIGHT_ID=?";
			$this->db->query($sql, array($input->FLIGHT_CODE, $input->FLIGHT_NAME, $this->webspice->now(), $this->webspice->get_user_id(), $input->FLIGHT_ID)); 

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_flight_info');
			return false;
		}
		
		#insert process
		$new_squence = $this->webspice->getLastInserted('TBL_FLIGHT_INFO','FLIGHT_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO TBL_FLIGHT_INFO
		(FLIGHT_ID, FLIGHT_CODE, FLIGHT_NAME, CREATED_BY, CREATED_DATE, STATUS)
		VALUES
		(?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
		$result = $this->db->query($sql, array(($new_squence+1), $input->FLIGHT_CODE, $input->FLIGHT_NAME, $this->webspice->get_user_id(), $this->webspice->now()));
		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'create_flight_info');
			return false;
		}
		
		$this->webspice->message_board('Flight data has been inserted successfully');
		$this->webspice->force_redirect($url_prefix . 'manage_flight_info');

	}


	// code for manage flight info
	public function manage_flight_info() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_flight_info');
		$this->webspice->permission_verify('manage_flight_info');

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
			SELECT TBL_FLIGHT_INFO.*
			FROM TBL_FLIGHT_INFO
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_FLIGHT_INFO', 
			$InputField = array(), 
			$Keyword = array('FLIGHT_CODE','FLIGHT_NAME'),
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

				$this->load->view('master_data/print_flight_info',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='TBL_FLIGHT_INFO', $KeyField='FLIGHT_ID', $key, $RedirectController='master_data_controller', $RedirectFunction='create_flight_info', $PermissionName='create_flight_info,manage_flight_info', $StatusCheck=null, $Log='edit_flight');          
				return false;
			break;

			case 'inactive':
				$this->webspice->action_executer($TableName='TBL_FLIGHT_INFO', $KeyField='FLIGHT_ID', $key, $RedirectURL='manage_flight_info', $PermissionName='manage_flight_info', $StatusCheck=7, $ChangeStatus=-7);
				return false;	
			break; 

			case 'active':
				$this->webspice->action_executer($TableName='TBL_FLIGHT_INFO', $KeyField='FLIGHT_ID', $key, $RedirectURL='manage_flight_info', $PermissionName='manage_flight_info', $StatusCheck=-7, $ChangeStatus=7);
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

		$this->load->view('master_data/manage_flight_info', $data);

	}


	// code for Create lounge create_lounge_settings
	public function create_lounge_settings($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_lounge_settings');
		$this->webspice->permission_verify('create_lounge_settings');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'LOUNGE_SETTING_ID'=>null,
				'LOUNGE_TYPE'=>null,
				'COMPLEMENTARY_ADULT_NO'=>null,
				'COMPLEMENTARY_CHILD_NO'=>null, 
				'PER_COMPLEMENTARY_ADULT_COST'=>null, 
				'PER_COMPLEMENTARY_CHILD_COST'=>null, 
				'PER_ON_PAYMENT_ADULT_COST'=>null,
				'PER_ON_PAYMENT_CHILD_COST'=>null
			);
		}

		$this->load->library('form_validation');
		$this->form_validation->set_rules('LOUNGE_TYPE','Lounge Type','required|trim|xss_clean');
		$this->form_validation->set_rules('COMPLEMENTARY_ADULT_NO','Complementary Adult No','required|trim|xss_clean');
		$this->form_validation->set_rules('COMPLEMENTARY_CHILD_NO','Complementary Child No','required|trim|xss_clean');
		$this->form_validation->set_rules('PER_COMPLEMENTARY_ADULT_COST','Pre Complementary Adult Cost','required|trim|xss_clean');
		$this->form_validation->set_rules('PER_COMPLEMENTARY_CHILD_COST','Pre Complementary Child Cost','required|trim|xss_clean');
		$this->form_validation->set_rules('PER_ON_PAYMENT_ADULT_COST','Pre on Payment Adult Cost','required|trim|xss_clean');
		$this->form_validation->set_rules('PER_ON_PAYMENT_CHILD_COST','Pre on Payment Child Cost','required|trim|xss_clean');
		
		if( !$this->form_validation->run() ){ 
			$this->load->view('master_data/create_lounge_settings', $data);
			return FALSE;
		}
		# get input post
		$input = $this->webspice->get_input('LOUNGE_SETTING_ID');
		
		$type_name = $this->db->query("SELECT HEAD_TITLE FROM TBL_HEAD WHERE HEAD_ID=".$input->LOUNGE_TYPE)->row();
		$type_name = $type_name->HEAD_TITLE;
		$type_name = explode(" ", $type_name);
		$type_name = strtolower($type_name[0]);

		// dd($input);
		
		#duplicate test
		#$this->webspice->db_field_duplicate_test("SELECT * FROM COST_CENTER WHERE COST_CENTER_NAME=? AND COST_CENTER_CODE=?", array( $input->COST_CENTER_NAME, $input->COST_CENTER_CODE), 'You are not allowed to enter duplicate cost center', 'COST_CENTER_ID', $input->COST_CENTER_ID, $data, 'master_data/create_cost_center');
		
		# remove cache
		$this->webspice->remove_cache('create_lounge_settings');
		// dd($type_name);
		# update process
		if( $input->LOUNGE_SETTING_ID ){

			#update query
			$sql = "UPDATE TBL_LOUNGE_SETTINGS SET LOUNGE_TYPE=?, TYPE_NAME=?, COMPLEMENTARY_ADULT_NO=?, COMPLEMENTARY_CHILD_NO=?, PER_COMPLEMENTARY_ADULT_COST=?, PER_COMPLEMENTARY_CHILD_COST=?, PER_ON_PAYMENT_ADULT_COST=?, PER_ON_PAYMENT_CHILD_COST=?, UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE LOUNGE_SETTING_ID=?";

			$this->db->query($sql, array($input->LOUNGE_TYPE, $type_name, $input->COMPLEMENTARY_ADULT_NO, $input->COMPLEMENTARY_CHILD_NO, $input->PER_COMPLEMENTARY_ADULT_COST, $input->PER_COMPLEMENTARY_CHILD_COST, $input->PER_ON_PAYMENT_ADULT_COST, $input->PER_ON_PAYMENT_CHILD_COST, $this->webspice->now(), $this->webspice->get_user_id(), $input->LOUNGE_SETTING_ID));
			// dd($type_name);

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_lounge_settings');
			return false;
		}
		
		#insert process
		$new_squence = $this->webspice->getLastInserted('TBL_LOUNGE_SETTINGS','LOUNGE_SETTING_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO TBL_LOUNGE_SETTINGS
		(LOUNGE_SETTING_ID, LOUNGE_TYPE, TYPE_NAME, COMPLEMENTARY_ADULT_NO, COMPLEMENTARY_CHILD_NO, PER_COMPLEMENTARY_ADULT_COST, PER_COMPLEMENTARY_CHILD_COST, PER_ON_PAYMENT_ADULT_COST, PER_ON_PAYMENT_CHILD_COST, CREATED_BY, CREATED_DATE, STATUS)
		VALUES
		(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
		$result = $this->db->query($sql, array(($new_squence+1), $input->LOUNGE_TYPE, $type_name, $input->COMPLEMENTARY_ADULT_NO, $input->COMPLEMENTARY_CHILD_NO, $input->PER_COMPLEMENTARY_ADULT_COST, $input->PER_COMPLEMENTARY_CHILD_COST, $input->PER_ON_PAYMENT_ADULT_COST, $input->PER_ON_PAYMENT_CHILD_COST, $this->webspice->get_user_id(), $this->webspice->now()));
		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'create_lounge_settings');
			return false;
		}
		
		$this->webspice->message_board('Lounge settings has been inserted');
		$this->webspice->force_redirect($url_prefix . 'manage_lounge_settings');
	}


	// code for manage lounge settings
	public function manage_lounge_settings($data=null) {
		
		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_lounge_settings');
		$this->webspice->permission_verify('manage_lounge_settings');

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
			SELECT TBL_LOUNGE_SETTINGS.*, TBL_HEAD.HEAD_TITLE FROM TBL_LOUNGE_SETTINGS INNER JOIN TBL_HEAD ON TBL_LOUNGE_SETTINGS.LOUNGE_TYPE = TBL_HEAD.HEAD_ID
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_LOUNGE_SETTINGS', 
			$InputField = array(), 
			$Keyword = array('TBL_HEAD.HEAD_TITLE', 'COMPLEMENTARY_ADULT_NO', 'COMPLEMENTARY_CHILD_NO', 'PER_COMPLEMENTARY_ADULT_COST', 'PER_COMPLEMENTARY_CHILD_COST', 'PER_ON_PAYMENT_ADULT_COST', 'PER_ON_PAYMENT_CHILD_COST'),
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

				$this->load->view('master_data/print_lounge_settings',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='TBL_LOUNGE_SETTINGS', $KeyField='LOUNGE_SETTING_ID', $key, $RedirectController='master_data_controller', $RedirectFunction='create_lounge_settings', $PermissionName='create_lounge_settings,manage_lounge_settings', $StatusCheck=null, $Log='edit_lounge_settings');          
				return false;
			break;

			case 'inactive':
				$this->webspice->action_executer($TableName='TBL_LOUNGE_SETTINGS', $KeyField='LOUNGE_SETTING_ID', $key, $RedirectURL='manage_lounge_settings', $PermissionName='manage_lounge_settings', $StatusCheck=7, $ChangeStatus=-7);
				return false;	
			break; 

			case 'active':
				$this->webspice->action_executer($TableName='TBL_LOUNGE_SETTINGS', $KeyField='LOUNGE_SETTING_ID', $key, $RedirectURL='manage_lounge_settings', $PermissionName='manage_lounge_settings', $StatusCheck=-7, $ChangeStatus=7);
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

		$this->load->view('master_data/manage_lounge_settings', $data);

	}


	public function create_branch_info($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_branch_info');
		$this->webspice->permission_verify('create_branch_info');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'BRANCH_ID'=>null,
				'BRANCH_CODE'=>null,
				'BRANCH_NAME'=>null,

			);
		}

		// dd($data);
		
		$this->load->library('form_validation');
		 $this->form_validation->set_rules('BRANCH_CODE','Branch code','required|trim|xss_clean');
		 $this->form_validation->set_rules('BRANCH_NAME','Branch name','required|trim|xss_clean');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('master_data/create_branch_info', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('BRANCH_ID');
		/* dd($input);*/
		
		#duplicate test
		// $this->webspice->db_field_duplicate_test("SELECT * FROM COST_CENTER WHERE COST_CENTER_NAME=? AND COST_CENTER_CODE=?", array( $input->COST_CENTER_NAME, $input->COST_CENTER_CODE), 'You are not allowed to enter duplicate cost center', 'COST_CENTER_ID', $input->COST_CENTER_ID, $data, 'master_data/create_cost_center');
		
		# remove cache
		$this->webspice->remove_cache('create_branch_info');
		
		# update process
		/*if( $input->HEAD_ID ){
			#update query
			$sql = "
			UPDATE TBL_HEAD SET COST_CENTER_ID=?, HEAD_TITLE=?, NATURE=?, UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE HEAD_ID=?";
			$this->db->query($sql, array($input->COST_CENTER_ID, $input->HEAD_TITLE, $input->NATURE, $this->webspice->now(), $this->webspice->get_user_id(), $input->HEAD_ID)); 

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_head');
			return false;
		}
		*/
		#insert process
		$new_squence = $this->webspice->getLastInserted('TBL_BRANCH','BRANCH_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO TBL_BRANCH
		(BRANCH_ID,BRANCH_CODE,BRANCH_NAME CREATED_BY, CREATED_DATE, STATUS)
		VALUES
		(?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
		$result = $this->db->query($sql, array(($new_squence+1),$input->BRANCH_CODE, $input->BRANCH_NAME, $this->webspice->get_user_id(), $this->webspice->now()));

		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'create_branch_info');
			return false;
		}
		
		$this->webspice->message_board('Head information has been inserted');
		$this->webspice->force_redirect($url_prefix . 'manage_branch_info');
	}


	public function manage_branch_info($data=null) {
		$url_prefix = $this->webspice->settings()->site_url_prefix;
		
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_cost_center');
		$this->webspice->permission_verify('manage_cost_center');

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
			SELECT TBL_BRANCH.*
			FROM TBL_BRANCH 
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_BRANCH', 
			$InputField = array(), 
			$Keyword = array('BRANCH_ID','BRANCH_CODE'),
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

				$this->load->view('master/print_option',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='TBL_BRANCH', $KeyField='BRANCH_ID', $key, $RedirectController='master_data_controller', $RedirectFunction='create_branch_info', $PermissionName='create_branch_info,manage_branch_info', $StatusCheck=null, $Log='edit_cost_center');          
				return false;
			break;
			  
			case 'inactive':
				$this->webspice->action_executer($TableName='TBL_BRANCH', $KeyField='BRANCH_ID', $key, $RedirectURL='manage_branch_info', $PermissionName='manage_branch_info', $StatusCheck=7, $ChangeStatus=-7);
				return false;	
			break; 

			case 'active':
				$this->webspice->action_executer($TableName='TBL_BRANCH', $KeyField='BRANCH_ID', $key, $RedirectURL='manage_branch_info', $PermissionName='manage_branch_info', $StatusCheck=-7, $ChangeStatus=7);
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

		$this->load->view('master_data/manage_branch_info', $data);
	}

	public function create_share_center($data=null) {
		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_share_center');
		$this->webspice->permission_verify('create_share_center');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
			'SHARE_CENTER_ID'=>null,
			'SHARE_CENTER_CODE'=>null,
			'SHARE_CENTER_NAME'=>null,  
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('SHARE_CENTER_CODE','share center code','required|trim|xss_clean');
		$this->form_validation->set_rules('SHARE_CENTER_NAME','share center code','required|trim|xss_clean');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('master_data/create_share_center',$data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('SHARE_CENTER_ID');
		// dd($input);
		
		#duplicate test
		$this->webspice->db_field_duplicate_test("SELECT * FROM TBL_SHARE_CENTER WHERE SHARE_CENTER_NAME=? AND SHARE_CENTER_CODE=?", array( $input->SHARE_CENTER_NAME, $input->SHARE_CENTER_CODE), 'You are not allowed to enter duplicate cost center', 'SHARE_CENTER_ID', $input->SHARE_CENTER_ID, $data, 'master_data/create_share_center');
		
		# remove cache
		$this->webspice->remove_cache('create_share_center');
		
		# update process
		if( $input->SHARE_CENTER_ID ){
			#update query
			$sql = "
			UPDATE SHARE_CENTER SET SHARE_CENTER_CODE=?, SHARE_CENTER_NAME=?,UPDATED_DATE=TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), UPDATED_BY=? WHERE SHARE_CENTER_ID=?";
			$this->db->query($sql, array($input->SHARE_CENTER_CODE, $input->SHARE_CENTER_NAME,  $this->webspice->now(), $this->webspice->get_user_id(), $input->SHARE_CENTER_ID)); 

			$this->webspice->message_board('Record has been updated!');
			$this->webspice->force_redirect($url_prefix.'manage_share_center');
			return false;
		}
		
		#create domestic lounge information
		$new_squence = $this->webspice->getLastInserted('TBL_SHARE_CENTER','SHARE_CENTER_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO TBL_SHARE_CENTER
		(SHARE_CENTER_ID, SHARE_CENTER_CODE, SHARE_CENTER_NAME, CREATED_BY, CREATED_DATE, STATUS)
		VALUES
		(?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), 7)";
		$result = $this->db->query($sql, array(($new_squence+1), $input->SHARE_CENTER_CODE, $input->SHARE_CENTER_NAME,$this->webspice->get_user_id(), $this->webspice->now()));
		
		if( !$result ){
			$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
			$this->webspice->force_redirect($url_prefix . 'create_share_center');
			return false;
		}
		
		$this->webspice->message_board('Share Center information has been inserted');
		$this->webspice->force_redirect($url_prefix . 'manage_share_center');
	}

	public function manage_share_center($data=null) {
			$url_prefix = $this->webspice->settings()->site_url_prefix;
		
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_share_center');
		$this->webspice->permission_verify('manage_share_center');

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
			SELECT TBL_SHARE_CENTER.*
			FROM TBL_SHARE_CENTER
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_SHARE_CENTER', 
			$InputField = array(), 
			$Keyword = array('SHARE_CENTER_NAME','CREATED_DATE','UPDATED_DATE', 'SHARE_CENTER_CODE'),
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

				$this->load->view('master_data/print_share_center',$data);
				return false;
			break;

			case 'edit':
				$this->webspice->edit_generator($TableName='SHARE_CENTER', $KeyField='SHARE_CENTER_ID', $key, $RedirectController='master_data_controller', $RedirectFunction='create_share_center', $PermissionName='create_share_center,manage_share_center', $StatusCheck=null, $Log='edit_share_center');          
				return false;
			break;
			  
			case 'inactive':
				$this->webspice->action_executer($TableName='TBL_SHARE_CENTER', $KeyField='SHARE_CENTER_ID', $key, $RedirectURL='manage_share_center', $PermissionName='manage_share_center', $StatusCheck=7, $ChangeStatus=-7);
				return false;	
			break; 

			case 'active':
				$this->webspice->action_executer($TableName='TBL_SHARE_CENTER', $KeyField='SHARE_CENTER_ID', $key, $RedirectURL='manage_share_center', $PermissionName='manage_cost_center', $StatusCheck=-7, $ChangeStatus=7);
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

	$this->load->view('master_data/manage_share_center',$data);
	}
	
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
?>