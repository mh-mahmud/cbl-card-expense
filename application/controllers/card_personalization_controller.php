<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Card_personalization_controller extends CI_Controller {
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
	public function upload_data($data=null) {
		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'upload_data');
		$this->webspice->permission_verify('upload_data');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'CARD_PERSONALIZATION_ID'=>null,
				'HEAD_ID'=>null,
				'UPLOAD_DATA_FILE'=>null
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('HEAD_ID','Head name','required|trim|xss_clean');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('card_personalization/upload_tmp_data', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('CARD_PERSONALIZATION_ID');
		$all_amount = array();

		/* previous head amount code */
		// $head_amount = $this->db->query("SELECT AMOUNT, TYPE FROM TBL_DISTRIBUTION WHERE HEAD_ID='".$input->HEAD_ID."' AND TRIM(HEAD_MODE) IS NULL")->result();


		$head_amount = $this->db->query("SELECT AMOUNT, TYPE FROM TBL_DISTRIBUTION WHERE HEAD_ID='".$input->HEAD_ID."' AND TYPE IN('variable', 'fixed') AND SUBHEAD=0")->result();
		// dd($head_amount);

		$head_type = $this->db->query("SELECT TYPE FROM TBL_DISTRIBUTION WHERE HEAD_ID=".$input->HEAD_ID)->row();
		$head_type = $head_type->TYPE;
		// dd($head_type);


		/* previouse share mode code */
		// $share_mode = $this->db->query("SELECT TBL_DISTRIBUTION.*, TBL_HEAD.HEAD_TITLE FROM TBL_DISTRIBUTION INNER JOIN TBL_HEAD ON TBL_DISTRIBUTION.SUBHEAD = TBL_HEAD.HEAD_ID WHERE TRIM(TBL_DISTRIBUTION.HEAD_MODE) IS NOT NULL AND TBL_DISTRIBUTION.HEAD_ID=".$input->HEAD_ID)->result();

		$share_mode = $this->db->query("SELECT TBL_DISTRIBUTION.*, TBL_SHARE_CENTER.SHARE_CENTER_NAME FROM TBL_DISTRIBUTION LEFT JOIN TBL_SHARE_CENTER ON TBL_DISTRIBUTION.SUBHEAD = TBL_SHARE_CENTER.SHARE_CENTER_ID WHERE TBL_DISTRIBUTION.HEAD_MODE = 'share' AND TBL_DISTRIBUTION.HEAD_ID=".$input->HEAD_ID)->result();
		// dd($share_mode);




		/*$share = array();
		foreach( $share_mode as $s ) {
			if( $s->HEAD_TITLE == 'Respective Branch' ) {
				$share[$s->HEAD_TITLE] = $s->AMOUNT;
			}else {
				$share[$s->SUBHEAD] = $s->AMOUNT;
			}
		}
		// dd($x);
		foreach( $share as $key => $val ) {
			if($key == 'Respective Branch') {
				echo "There is respective branch<br />";
			}
			else {
				echo "Hello World<br />";
			}
		}
		dd($head_amount);*/






		foreach($head_amount as $amount) {
			$all_amount[] = $amount->AMOUNT;
		}
		$total_amount = array_sum($all_amount);

		// dd($total_amount);
		

		if( $_FILES['UPLOAD_DATA_FILE'] ) {

			$file_name = $_FILES['UPLOAD_DATA_FILE']['name'];
			$chk_ext = explode(".", $file_name);
			if( (strtolower(end($chk_ext)) !== "csv") ) {
				$this->webspice->message_board("Your file type must be in csv format");
				$this->load->view('card_personalization/upload_tmp_data', $data);
				return false;
			}
			
			$fname = $_FILES['UPLOAD_DATA_FILE']['tmp_name'];
			$handle = fopen($fname, "r");
			$my_data = array();
			while ( ($up_data = fgetcsv($handle, 1000, ",")) !== FALSE ) {
				$my_data[] = $up_data;
			}
			fclose($handle);

			// dd($my_data);

			if( $head_type == 'fixed' || $head_type == 'variable' ) :
				if( count($my_data[0]) != 2 ) {
					$this->webspice->message_board("Wrong format. your file must contain client id and card number column");
					$this->load->view('card_personalization/upload_tmp_data', $data);
					return false;
				}
				
				unset($my_data[0]);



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
				// dd( preg_replace("/\s+/", "", $my_data[1][0]) );




				// dd(count($share_mode));
				if( count($share_mode) >= 2 ) {

					$share = array();
					/*foreach( $share_mode as $s ) {
						if( $s->SHARE_CENTER_NAME == 'Respective Branch' ) {
							$share[$s->SHARE_CENTER_NAME] = $s->AMOUNT;
						}else {
							$share[$s->SUBHEAD] = $s->AMOUNT;
						}
					}*/

					foreach( $share_mode as $s ) {
						if( $s->SUBHEAD == $this->webspice->settings()->respective_branch_head_code ) {
							$share['Respective Branch'] = $s->AMOUNT;
						}else {
							$share[$s->SUBHEAD] = $s->AMOUNT;
						}
					}

					// dd($share);
					$trans_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION', 'CARD_TRANS_ID');
					foreach( $share as $key => $val ) {
						
						if( $key == 'Respective Branch' ) {

							#insert process
							$new_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION','CARD_PERSONALIZATION_ID');
							$j=1;
							foreach( $my_data as $data_x ) :
							$sql = "
							INSERT INTO TBL_CARD_PERSONALIZATION
							(CARD_PERSONALIZATION_ID, CARD_TRANS_ID, CLIENT_ID, CARD_NUMBER, CLIENT_NAME, CARD_TYPE, BRANCH_ID, FLAG, HEAD_ID, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
							VALUES
							(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), -7)";
							$result = $this->db->query($sql, array(($new_squence+$j), ($trans_squence+1), preg_replace("/\s+/", "", $data_x[0]), preg_replace("/\s+/", "", $data_x[1]), $data_x[2]['customer_name'], $data_x[2]['card_type'], $data_x[2]['branch_id'], 0, $input->HEAD_ID, ( ($total_amount*$val) / 100 ), $this->webspice->get_user_id(), $this->webspice->now()));

							$j++;
							endforeach;

						}
						else {
							#insert process
							$new_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION','CARD_PERSONALIZATION_ID');
							$j=1;
							foreach( $my_data as $data_x ) :
							$sql = "
							INSERT INTO TBL_CARD_PERSONALIZATION
							(CARD_PERSONALIZATION_ID, CARD_TRANS_ID, CLIENT_ID, CARD_NUMBER, CLIENT_NAME, CARD_TYPE, BRANCH_ID, SHARE_ID, FLAG, HEAD_ID, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
							VALUES
							(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), -7)";
							$result = $this->db->query($sql, array(($new_squence+$j), ($trans_squence+1), preg_replace("/\s+/", "", $data_x[0]), preg_replace("/\s+/", "", $data_x[1]), $data_x[2]['customer_name'], $data_x[2]['card_type'], $data_x[2]['branch_id'], $key, 1, $input->HEAD_ID, ( ($total_amount*$val) / 100 ), $this->webspice->get_user_id(), $this->webspice->now()));

							$j++;
							endforeach;
						}
					}



				}
				else {



					#insert process
					$new_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION','CARD_PERSONALIZATION_ID');
					$trans_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION', 'CARD_TRANS_ID');
					$j=1;
					foreach( $my_data as $data_x ) :
					$sql = "
					INSERT INTO TBL_CARD_PERSONALIZATION
					(CARD_PERSONALIZATION_ID, CARD_TRANS_ID, CLIENT_ID, CARD_NUMBER, CLIENT_NAME, CARD_TYPE, BRANCH_ID, FLAG, HEAD_ID, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
					VALUES
					(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), -7)";
					$result = $this->db->query($sql, array(($new_squence+$j), ($trans_squence+1), preg_replace("/\s+/", "", $data_x[0]), preg_replace("/\s+/", "", $data_x[1]), $data_x[2]['customer_name'], $data_x[2]['card_type'], $data_x[2]['branch_id'], 0, $input->HEAD_ID, $total_amount, $this->webspice->get_user_id(), $this->webspice->now()));

					$j++;
					endforeach;
				}

			elseif( $head_type == 'na' ) :
				if( count($my_data[0]) !== 3 ) {
					$this->webspice->message_board("Wrong format. your file must contain client id, card number and amount column");
					$this->load->view('card_personalization/upload_tmp_data', $data);
					return false;
				}
				
				unset($my_data[0]);

				/*$sql_data = array();
				foreach( $my_data as $data ) {
					$sql = $this->db->query("SELECT * FROM TMP_DATA WHERE CLIENT_ID =".$data[0])->row();
					if(empty($sql)) {
						$this->webspice->message_board("Client id ".$data[0] . " is mismatch in api. please upload corect data");
						$this->load->view('card_personalization/upload_tmp_data', $data);
						return false;
					}
					$sql_data[] = $sql;
				}*/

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
				// dd($xml_data);



				$count_my_data = count($my_data);
				for($i=1; $i<=$count_my_data; $i++) {
					array_push($my_data[$i], $xml_data[$i-1]);
				}
				// dd($my_data);
				if( count($share_mode) >= 2 ) {

					$share = array();
					foreach( $share_mode as $s ) {
						if( $s->SUBHEAD == $this->webspice->settings()->respective_branch_head_code ) {
							$share['Respective Branch'] = $s->AMOUNT;
						}else {
							$share[$s->SUBHEAD] = $s->AMOUNT;
						}
					}
					// dd($my_data);

					$trans_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION', 'CARD_TRANS_ID');
					foreach( $share as $key => $val ) {
						
						if( $key == 'Respective Branch' ) {

							#insert process
							$new_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION','CARD_PERSONALIZATION_ID');
							$j=1;
							foreach( $my_data as $data_x ) :
							$sql = "
							INSERT INTO TBL_CARD_PERSONALIZATION
							(CARD_PERSONALIZATION_ID, CARD_TRANS_ID, CLIENT_ID, CARD_NUMBER, CLIENT_NAME, CARD_TYPE, BRANCH_ID, FLAG, HEAD_ID, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
							VALUES
							(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), -7)";
							$result = $this->db->query($sql, array(($new_squence+$j), ($trans_squence+1), preg_replace("/\s+/", "", $data_x[0]), preg_replace("/\s+/", "", $data_x[1]), $data_x[3]['customer_name'], $data_x[3]['card_type'], $data_x[3]['branch_id'], 0, $input->HEAD_ID, ( ($data_x[2]*$val) / 100 ), $this->webspice->get_user_id(), $this->webspice->now()));

							$j++;
							endforeach;

						}
						else {
							#insert process
							$new_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION','CARD_PERSONALIZATION_ID');

							$j=1;
							foreach( $my_data as $data_x ) :
							$sql = "
							INSERT INTO TBL_CARD_PERSONALIZATION
							(CARD_PERSONALIZATION_ID, CARD_TRANS_ID, CLIENT_ID, CARD_NUMBER, CLIENT_NAME, CARD_TYPE, BRANCH_ID, SHARE_ID, FLAG, HEAD_ID, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
							VALUES
							(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), -7)";
							$result = $this->db->query($sql, array(($new_squence+$j), ($trans_squence+1), preg_replace("/\s+/", "", $data_x[0]), preg_replace("/\s+/", "", $data_x[1]), $data_x[3]['customer_name'], $data_x[3]['card_type'], $data_x[3]['branch_id'], $key, 1, $input->HEAD_ID, ( ($data_x[2]*$val) / 100 ), $this->webspice->get_user_id(), $this->webspice->now()));

							$j++;
							endforeach;
						}
					}





				}
				else {

					#insert process
					$new_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION','CARD_PERSONALIZATION_ID');
					$trans_squence = $this->webspice->getLastInserted('TBL_CARD_PERSONALIZATION', 'CARD_TRANS_ID');
					$j=1;
					foreach( $my_data as $data_x ) :
					$sql = "
					INSERT INTO TBL_CARD_PERSONALIZATION
					(CARD_PERSONALIZATION_ID, CARD_TRANS_ID, CLIENT_ID, CARD_NUMBER, CLIENT_NAME, CARD_TYPE, BRANCH_ID, FLAG, HEAD_ID, AMOUNT, CREATED_BY, CREATED_DATE, STATUS)
					VALUES
					(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'), -7)";
					$result = $this->db->query($sql, array(($new_squence+$j), ($trans_squence+1), preg_replace("/\s+/", "", $data_x[0]), preg_replace("/\s+/", "", $data_x[1]), $data_x[3]['customer_name'], $data_x[3]['card_type'], $data_x[3]['branch_id'], 0, $input->HEAD_ID, $data_x[2], $this->webspice->get_user_id(), $this->webspice->now()));

					$j++;
					endforeach;

				}

			endif;

			if( !$result ){
				$this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
				$this->webspice->force_redirect($url_prefix . 'upload_data');
				return false;
			}
			
			$this->webspice->message_board('CSV uploaded successfully');
			$this->webspice->force_redirect($url_prefix . 'card_transections/upload_all_data/'.$this->webspice->encrypt_decrypt($input->HEAD_ID, 'encrypt'));
		}

	}

	// public function upload_all_data() {

	// }

	public function manage_data($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_data');
		$this->webspice->permission_verify('manage_data');

		$this->load->database();
		$orderby = ' ';
		$groupby = null;
		$where = ' WHERE TBL_CARD_PERSONALIZATION.STATUS = 7';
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
			SELECT TBL_CARD_PERSONALIZATION.*, TBL_HEAD.HEAD_TITLE  FROM TBL_CARD_PERSONALIZATION INNER JOIN TBL_HEAD ON TBL_HEAD.HEAD_ID = TBL_CARD_PERSONALIZATION.HEAD_ID
		";

		// $initialSQL = "
		// 	SELECT TBL_CARD_PERSONALIZATION.CARD_PERSONALIZATION_ID, TBL_CARD_PERSONALIZATION.CLIENT_ID, TBL_CARD_PERSONALIZATION.CARD_NUMBER, TBL_CARD_PERSONALIZATION.CLIENT_NAME, TBL_CARD_PERSONALIZATION.CARD_TYPE, TBL_CARD_PERSONALIZATION.BRANCH_ID AS BRANCH, TBL_CARD_PERSONALIZATION.HEAD_ID, TBL_CARD_PERSONALIZATION.AMOUNT, TBL_CARD_PERSONALIZATION.CREATED_BY, TBL_CARD_PERSONALIZATION.CREATED_DATE, TBL_CARD_PERSONALIZATION.STATUS, TBL_HEAD.HEAD_TITLE  FROM TBL_CARD_PERSONALIZATION INNER JOIN TBL_HEAD ON TBL_HEAD.HEAD_ID = TBL_CARD_PERSONALIZATION.HEAD_ID INNER JOIN TBL_HEAD ON TBL_HEAD.HEAD_ID = TBL_CARD_PERSONALIZATION.BRANCH
		// ";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_CARD_PERSONALIZATION', 
			$InputField = array(), 
			$Keyword = array('CLIENT_ID','CARD_NUMBER','CLIENT_NAME', 'CARD_TYPE', 'BRANCH_ID', 'AMOUNT', 'CREATED_DATE', 'TBL_HEAD.HEAD_TITLE'),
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

				$this->load->view('card_personalization/print_manage_data',$data);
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
				$head_id = $this->webspice->encrypt_decrypt($key, 'decrypt');

				$sql = $this->db->query("SELECT * FROM TBL_CARD_PERSONALIZATION WHERE HEAD_ID='".$head_id."' AND STATUS = -7");
				$result = $sql->result();
				$data['get_record'] = $result;
				$data['head_id'] = $head_id;
				$data['trans_id'] = $result[0]->CARD_TRANS_ID;
				// dd($data);
				$this->load->view('card_personalization/upload_data', $data);
				return false;
			break;

			case 'approved':
				$id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$trans_id = $this->webspice->encrypt_decrypt( $this->uri->segment(4), 'decrypt' );
				$card_data = $this->webspice->encrypt_decrypt( $this->uri->segment(5), 'decrypt' );
				$card_data = explode("|", $card_data);

				$transection = $card_data[0];
				$head = $card_data[1];
				$amount = $card_data[2];
				$ids = explode("|", $id);
				$count_id = count($ids);

				foreach( $ids as $key => $val ) {
					// echo $key . ' - ' . $val . '<br />';
					$result = $this->db->query("UPDATE TBL_CARD_PERSONALIZATION SET STATUS = 7 WHERE CARD_TRANS_ID = '".$trans_id."' AND CARD_PERSONALIZATION_ID=".$val);
				}
				if( $result ) {

					#insert process
					$new_squence = $this->webspice->getLastInserted('TBL_CARD_TRANSECTIONS','TRANSECTION_ID');
					$sql = "
					INSERT INTO TBL_CARD_TRANSECTIONS
					(TRANSECTION_ID, CARD_TRANS_ID, HEAD_ID, AMOUNT, CREATED_DATE)
					VALUES
					(?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'))";
					$result = $this->db->query($sql, array(($new_squence+1), $transection, $head, $amount, $this->webspice->now()));


					$this->webspice->message_board('Data approved & successfully uploaded');
					$this->webspice->force_redirect($url_prefix . 'manage_data');
				}
				return false;
			break;
			case 'cancel':
				$trans_id = $this->webspice->encrypt_decrypt( $this->uri->segment(4), 'decrypt' );
				// dd($trans_id);
				$id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$ids = explode("|", $id);
				$count_id = count($ids);

				foreach( $ids as $key => $val ) {
					// echo $key . ' - ' . $val . '<br />';
					$result = $this->db->query("DELETE TBL_CARD_PERSONALIZATION WHERE CARD_TRANS_ID = '".$trans_id."' AND CARD_PERSONALIZATION_ID=".$val);
				}
				if( $result ) {
					$this->webspice->message_board('Data removed successfully');
					$this->webspice->force_redirect($url_prefix . 'manage_data');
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

		$this->load->view('card_personalization/manage_data', $data);

	}


	// card transections
	public function card_transections() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'card_transections');
		$this->webspice->permission_verify('card_transections');

		$this->load->database();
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
			SELECT TBL_CARD_TRANSECTIONS.*, TBL_HEAD.HEAD_TITLE  FROM TBL_CARD_TRANSECTIONS INNER JOIN TBL_HEAD ON TBL_HEAD.HEAD_ID = TBL_CARD_TRANSECTIONS.HEAD_ID
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_CARD_TRANSECTIONS', 
			$InputField = array(), 
			$Keyword = array('CARD_TRANS_ID', 'CREATED_DATE', 'AMOUNT', 'TBL_HEAD.HEAD_TITLE'),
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

				$this->load->view('card_personalization/print_manage_data',$data);
				return false;
			break;

			/*case 'details_expense':
				
				$trans_id = $this->webspice->encrypt_decrypt( $key, 'decrypt' );
				$sql = $this->db->query("SELECT TBL_CARD_PERSONALIZATION.*, TBL_HEAD.HEAD_TITLE  FROM TBL_CARD_PERSONALIZATION INNER JOIN TBL_HEAD ON TBL_HEAD.HEAD_ID = TBL_CARD_PERSONALIZATION.HEAD_ID WHERE TBL_CARD_PERSONALIZATION.STATUS = '7' AND TBL_CARD_PERSONALIZATION.CARD_TRANS_ID=".$trans_id)->result();
				// dd($sql);
				$data['get_record'] = $sql;
				$this->load->view('card_personalization/details_expense', $data);

				return false;
			break;*/

			// create details expense page as search able

			case 'details_expense':
				
				$trans_id = $this->webspice->encrypt_decrypt( $key, 'decrypt' );
				$sql = $this->db->query("SELECT TBL_CARD_PERSONALIZATION.*, TBL_HEAD.HEAD_TITLE  FROM TBL_CARD_PERSONALIZATION INNER JOIN TBL_HEAD ON TBL_HEAD.HEAD_ID = TBL_CARD_PERSONALIZATION.HEAD_ID WHERE TBL_CARD_PERSONALIZATION.STATUS = '7' AND TBL_CARD_PERSONALIZATION.CARD_TRANS_ID=".$trans_id)->result();
				// dd($sql);
				$data['get_record'] = $sql;
				$this->load->view('card_personalization/details_expense', $data);

				return false;
			break;

			case 'upload_all_data':
				$head_id = $this->webspice->encrypt_decrypt($key, 'decrypt');

				$sql = $this->db->query("SELECT * FROM TBL_CARD_PERSONALIZATION WHERE HEAD_ID='".$head_id."' AND STATUS = -7");
				$result = $sql->result();
				$data['get_record'] = $result;
				$data['head_id'] = $head_id;
				$data['trans_id'] = $result[0]->CARD_TRANS_ID;
				// dd($data);
				$this->load->view('card_personalization/upload_data', $data);
				return false;
			break;

			case 'approved':
				$id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$trans_id = $this->webspice->encrypt_decrypt( $this->uri->segment(4), 'decrypt' );
				$card_data = $this->webspice->encrypt_decrypt( $this->uri->segment(5), 'decrypt' );
				$card_data = explode("|", $card_data);

				$transection = $card_data[0];
				$head = $card_data[1];
				$amount = $card_data[2];
				$ids = explode("|", $id);
				$count_id = count($ids);

				foreach( $ids as $key => $val ) {
					// echo $key . ' - ' . $val . '<br />';
					$result = $this->db->query("UPDATE TBL_CARD_PERSONALIZATION SET STATUS = 7 WHERE CARD_TRANS_ID = '".$trans_id."' AND CARD_PERSONALIZATION_ID=".$val);
				}
				if( $result ) {

					#insert process
					$new_squence = $this->webspice->getLastInserted('TBL_CARD_TRANSECTIONS','TRANSECTION_ID');
					$sql = "
					INSERT INTO TBL_CARD_TRANSECTIONS
					(TRANSECTION_ID, CARD_TRANS_ID, HEAD_ID, AMOUNT, CREATED_DATE)
					VALUES
					(?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'))";
					$result = $this->db->query($sql, array(($new_squence+1), $transection, $head, $amount, $this->webspice->now()));


					$this->webspice->message_board('Data approved & successfully uploaded');
					$this->webspice->force_redirect($url_prefix . 'card_transections');
				}
				return false;
			break;
			case 'cancel':
				$trans_id = $this->webspice->encrypt_decrypt( $this->uri->segment(4), 'decrypt' );
				// dd($trans_id);
				$id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$ids = explode("|", $id);
				$count_id = count($ids);

				foreach( $ids as $key => $val ) {
					// echo $key . ' - ' . $val . '<br />';
					$result = $this->db->query("DELETE TBL_CARD_PERSONALIZATION WHERE CARD_TRANS_ID = '".$trans_id."' AND CARD_PERSONALIZATION_ID=".$val);
				}
				if( $result ) {
					$this->webspice->message_board('Data removed successfully');
					$this->webspice->force_redirect($url_prefix . 'card_transections');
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

		$this->load->view('card_personalization/card_transections', $data);

	}

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
?>