<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class expenditure_controller extends CI_Controller {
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

	public function test(){
		$proinfo = $this->db->query("SELECT * FROM TBL_PRODUCT WHERE PRODUCT_ID='".$_POST['product_id']."'")->row();
		echo json_encode($proinfo);
		exit;
	}

	public function card_test(){
		$proinfo = $this->db->query("SELECT type,sum(amount) as amount FROM TBL_DISTRIBUTION WHERE head_id='".$_POST['head_id']."' and head_mode is null group by type")->row();
		echo json_encode($proinfo);
		exit;
	}

	public function create_expenditure($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;

		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'create_expenditure');
		$this->webspice->permission_verify('create_expenditure');
		
		if( !isset($data['edit']) ){
			$data['edit'] = array(
				'GE_ID'=>null,
				'COST_CENTER_ID'=>null,
				'HEAD_ID'=>null,
				'AMOUNT'=>null,
				'REMARKS'=>null
			);
		}
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('COST_CENTER_ID','Cost center ID','required|trim|xss_clean');
		$this->form_validation->set_rules('HEAD_ID','Head title','required|trim|xss_clean');
		$this->form_validation->set_rules('AMOUNT','Amount','required|trim|xss_clean');
		$this->form_validation->set_rules('REMARKS','Remarks','required|trim|xss_clean');
		

		if( !$this->form_validation->run() ){ 
			$this->load->view('expenditure/create_expenditure', $data);
			return FALSE;
		}
		
		# get input post
		$input = $this->webspice->get_input('GE_ID');
		// dd($input);
		$result=$this->db->query("Select * from TBL_DISTRIBUTION Where HEAD_ID=?",array($input->HEAD_ID))->result();
		//dd($result);
		#duplicate test
		//$this->webspice->db_field_duplicate_test("SELECT * FROM TBL_GENERAL_EXPENDITURE WHERE COST_CENTER_ID=? AND HEAD_ID=? AND AMOUNT=?", array( $input->COST_CENTER_ID, $input->HEAD_ID, $input->AMOUNT), 'You are not allowed to enter duplicate general expenditure', 'GE_ID', $input->GE_ID, $data, 'expenditure/create_expenditure');
		
		# remove cache
		//$this->webspice->remove_cache('create_expenditure');
		
		$this->db->trans_begin();
		
		#insert process
		$new_squence = $this->webspice->getLastInserted('TBL_TRANSACTION_SUMMARY','TRANSACTION_ID');
		// dd($new_squence);
		$sql = "
		INSERT INTO TBL_TRANSACTION_SUMMARY
		(TRANSACTION_ID, HEAD_ID, COST_CENTER_TYPE, AMOUNT, REMARKS, CREATED_BY, CREATED_DATE)
		VALUES
		(?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'))";
		$insert_transaction = $this->db->query($sql, array(($new_squence+1), $input->HEAD_ID, "GE", $input->AMOUNT, $input->REMARKS, $this->webspice->get_user_id(), $this->webspice->now()));
		
		foreach ($result as $key=>$value) {
			$share_percent = $value->AMOUNT;
				//dd('here');
			$branch_id=null;
			if($value->SUBHEAD == $this->webspice->settings()->respective_branch_head_code){
			
				if($this->webspice->get_user("USER_TYPE")== "authority_user"){
					$branch_id=$input->RESPECTIVE_BRANCH;
					}
					else {
					 	$branch_id= $this->webspice->get_user("BRANCH_ID");
					}
				}
					$Share_amount= ($input->AMOUNT*$share_percent)/100;
					
					$new_squence_details = $this->webspice->getLastInserted('TBL_TRANSANTION_DETAILS','ID');
					$sql = "
					INSERT INTO TBL_TRANSANTION_DETAILS
		(ID,TRANSACTION_ID, DISTRIBUTION_ID, BRANCH_ID, AMOUNT,CREATED_BY, CREATED_DATE)
		VALUES
		(?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'))";
		$insert_transaction = $this->db->query($sql, array(($new_squence_details+1),($new_squence+1), $value->ID, $branch_id, $Share_amount, $this->webspice->get_user_id(), $this->webspice->now()));
			
		}
		if ($this->db->trans_status() === FALSE)
	{
    $this->db->trans_rollback();
    $this->webspice->message_board('We could not execute your request. Please tray again later or report to authority.');
    $this->webspice->force_redirect($url_prefix . 'create_expenditure');
	}
	else
	{
    $this->db->trans_commit();
	}

		// $share_data = $this->db->query("SELECT * FROM ");
		
		$this->webspice->message_board('Genereal Expenditure has been inserted');
		$this->webspice->force_redirect($url_prefix . 'manage_expenditure');

	}


	public function manage_expenditure($data=null) {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'manage_expenditure');
		$this->webspice->permission_verify('manage_expenditure');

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
			Select TBL_TRANSACTION_SUMMARY.*,TBL_HEAD.HEAD_TITLE from TBL_TRANSACTION_SUMMARY 
			inner join tbl_head on TBL_TRANSACTION_SUMMARY.HEAD_ID= TBL_HEAD.HEAD_ID
		";
		
		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_GENERAL_EXPENDITURE', 
			$InputField = array(), 
			$Keyword = array('AMOUNT','REMARKS', 'TBL_HEAD.HEAD_TITLE'),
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

				$this->load->view('expenditure/print_expenditure',$data);
				return false;
			break;

/*			case 'edit':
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
			break;*/

			/*case 'preview':
				$this->load->view('master_data/create_head_2');
			break;

			case 'distribution':
				$exp_id = $this->webspice->encrypt_decrypt($key, 'decrypt');
				$exp_data = $this->db->query("SELECT * FROM TBL_GENERAL_EXPENDITURE WHERE STATUS = 7");
				$exp_data = $exp_data->row();
				$head_id = $exp_data->HEAD_ID;
				$amount = $exp_data->AMOUNT;

				// $share_data = $this->db->query("SELECT * FROM TBL_DISTRIBUTION WHERE HEAD_ID=3 AND HEAD_MODE='share'");
				$share_data = $this->db->query("SELECT * FROM TBL_DISTRIBUTION WHERE HEAD_ID=".$head_id);
				$share_data = $share_data->result_array();
				$share_count = count($share_data);
				$new_amount = array();

				foreach( $share_data as $share ) {
					$new_amount[] = ($amount*$share['AMOUNT'])/100;
				}
				
				// dd($share_data);
				#insert process
				$i=0;
				foreach($share_data as $s_data) {

					// for($i=0; $i<count($new_amount); $i++) {
						$new_squence = $this->webspice->getLastInserted('TBL_SHARE_DISTRIBUTION','SHARE_DISTRIBUTION_ID');
						// dd($new_squence);
						$sql = "
						INSERT INTO TBL_SHARE_DISTRIBUTION
						(SHARE_DISTRIBUTION_ID, COST_CENTER_TYPE, EXPENSE_ID, HEAD_ID, HEAD_TYPE, HEAD_MODE, SUBHEAD, AMOUNT, CREATED_BY, CREATED_DATE)
						VALUES
						(?, ?, ?, ?, ?, ?, ?, ?, ?, TO_DATE(?,'yyyy-mm-dd hh:mi:ss'))";
						$result = $this->db->query($sql, array(($new_squence+1), 'GE', $exp_id, $s_data['HEAD_ID'], $s_data['TYPE'], $s_data['HEAD_MODE'], $s_data['SUBHEAD'], $new_amount[$i], $this->webspice->get_user_id(), $this->webspice->now()));
					// }
						$i++;
				}

				$this->db->query("UPDATE TBL_GENERAL_EXPENDITURE SET STATUS = 8 WHERE GE_ID=".$exp_id);

				$this->webspice->message_board('Genereal Expenditure has been inserted');
				$this->webspice->force_redirect($url_prefix . 'manage_expenditure');

				
				echo "<pre>";
				print_r($new_amount);
				return false;
			break;
*/
			case 'view_distribution':
				$tran_id = $this->webspice->encrypt_decrypt($key, 'decrypt');

				$expense = $this->db->query("SELECT TBL_TRANSANTION_DETAILS.*,TBL_TRANSACTION_SUMMARY.HEAD_ID,TBL_TRANSACTION_SUMMARY.REMARKS ,TBL_HEAD.HEAD_TITLE,TBL_BRANCH.BRANCH_NAME,
TBL_DISTRIBUTION.SUBHEAD,TBL_SHARE_CENTER.SHARE_CENTER_NAME
FROM TBL_TRANSANTION_DETAILS INNER JOIN TBL_TRANSACTION_SUMMARY on TBL_TRANSACTION_SUMMARY.TRANSACTION_ID= TBL_TRANSANTION_DETAILS.TRANSACTION_ID
INNER JOIN TBL_HEAD ON TBL_TRANSACTION_SUMMARY.HEAD_ID=TBL_HEAD.HEAD_ID 
LEFT JOIN TBL_BRANCH ON TBL_BRANCH.BRANCH_ID=TBL_TRANSANTION_DETAILS.BRANCH_ID
INNER JOIN TBL_DISTRIBUTION ON TBL_DISTRIBUTION.ID=TBL_TRANSANTION_DETAILS.DISTRIBUTION_ID
LEFT JOIN TBL_SHARE_CENTER ON TBL_SHARE_CENTER.SHARE_CENTER_ID=TBL_DISTRIBUTION.SUBHEAD
WHERE TBL_TRANSANTION_DETAILS.TRANSACTION_ID=".$tran_id)->result();
				$remarks = $this->db->query("SELECT * FROM TBL_TRANSACTION_SUMMARY WHERE TRANSACTION_ID=".$tran_id)->row();
				$data = array();
				$data['expense'] = $expense;
				$data['remarks'] = $remarks;

				//dd($remarks);

				$this->load->view('expenditure/view_expense', $data);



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

		$this->load->view('expenditure/manage_expenditure', $data);

	}


	public function get_head_by_cost_center()
	{
		$cost_center_id = $this->input->post('cost_center_id');
		$select_sql= "SELECT TBL_HEAD.* FROM TBL_HEAD WHERE TBL_HEAD.COST_CENTER_ID=?";
		$cost_center_list = $this->db->query($select_sql,array($cost_center_id))->result();

		// dd($cost_center_list);

		$option_menu ='<option value="">--Select One--</option>';
		if(	$cost_center_list	)
		{
			foreach($cost_center_list as $list)
			{
				$option_menu.='<option value='.$list->HEAD_ID.'>'.$list->HEAD_TITLE.'</option>';
			}

			echo $option_menu;
			exit;

		}
	}
		public function respective_branch_verify()
	{
		if ($this->webspice->get_user("USER_TYPE")!= "authority_user"){
			echo"not required";
			exit;
			}
		$head_id = $this->input->post('head_id');
		$select_sql= "SELECT TBL_DISTRIBUTION.* FROM TBL_DISTRIBUTION WHERE TBL_DISTRIBUTION.HEAD_ID=? AND SUBHEAD=?";
		$head_list = $this->db->query($select_sql,array($head_id,$this->webspice->settings()->respective_branch_head_code))->result();

		// dd($cost_center_list);

		if(	$head_list	)
		{
			echo "found";
			exit;

		}
	}

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
?>