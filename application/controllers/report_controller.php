<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Report_controller extends CI_Controller {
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

	/* start airport report */
	public function details_airport_lounge_expense() {

		/*echo "Hello World";
		exit();*/
		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'details_airport_lounge_expense');
		$this->webspice->permission_verify('details_airport_lounge_expense');

		$this->load->database();
		$orderby = ' ';
		$groupby = "  ";
		$where = ' ';
		$page_index = 0;
		$no_of_record = 400;
		$limit = null;
		$filter_by = 'Last Created';
		$data['pager'] = null;
		$criteria = $this->uri->segment(2);
		$key = $this->uri->segment(3);
		if ($criteria == 'page') {
			$page_index = (int)$key;
			$page_index < 0 ? $page_index=0 : $page_index=$page_index;
		}

		$initialSQL = " SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME
			FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID ";



	   	# filtering records
	    if( $this->input->post('filter') ){
				$result = $this->webspice->filter_generator(
				$TableName = 'TBL_AIRPORT_LOUNGE', 
				$InputField = array('HEAD_ID'), 
				$Keyword = array('IN_TIME','CLIENT_ID','CARD_NO', 'CLIENT_NAME', 'CARD_CATEGORY', 'CARD_TYPE', 'BRANCH_ID', 'NUMBER_OF_ADULT_GUEST', 'NUMBER_OF_UNDER_TWELVE', 'COMPLEMENTARY_ADULT_GUEST_NO', 'REMARKS', 'TBL_FLIGHT_INFO.FLIGHT_NAME'),
				// $AdditionalWhere = ' TBL_AIRPORT_LOUNGE.HEAD_ID=10 ',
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
				// dd("Hello World");
				if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
					$_SESSION['sql'] = $initialSQL . $where . $orderby;
					$_SESSION['filter_by'] = $filter_by;
				}

				$record = $this->db->query( $_SESSION['sql'] );										 		
				$data['get_record'] = $record->result();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('report/print_details_airport_lounge_expense',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		// dd($sql);

		# only for pager
		// if( $criteria == 'page' ){
		// 	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
		// 		$sql = $sql;
		// 	}
		// 	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
		// 	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
		// 	$sql = $sql . $limit;
		// }

		// # load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		// }

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();

		// dd($result);


		if($this->input->post('filter')) {

			if( $this->input->post('HEAD_ID') == 0 ) {
				$data['get_record'] = $this->db->query("SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID")->result();

				$data['filter_by'] = "Domestic & International Lounge";
			}
			else {
				$data['get_record'] = $result;
				// $data['area_type'] = count($result) ? $result[0]->AREA_TYPE : null;
				$data['filter_by'] = $filter_by;
			}

		}
		else {
			// $data['get_record'] = $result;
			$data['get_record'] = array();
			// $data['area_type'] = count($result) ? $result[0]->AREA_TYPE : null;
			$data['filter_by'] = $filter_by;
		}

		// if($this->input->post('filter')) {

		// 	$data['get_record'] = $result;
		// 	// $data['area_type'] = count($result) ? $result[0]->AREA_TYPE : null;
		// 	$data['filter_by'] = $filter_by;
		// }
		// else {
		// 	$data['get_record'] = array();
		// 	$data['filter_by'] = $filter_by;
		// }

		// dd($result);

		

		$this->load->view('report/details_airport_lounge_expense', $data);

	}

	public function summary_of_airport_lounge_expense() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'summary_of_airport_lounge_expense');
		$this->webspice->permission_verify('summary_of_airport_lounge_expense');

		$this->load->database();
		$orderby = ' ';
		$groupby = " GROUP BY TO_DATE (a.CREATED_DATE), A.LOUNGE_SETTINGS_ID ";
		$where = ' ';
		$page_index = 0;
		$no_of_record = 400;
		$limit = null;
		$filter_by = 'Last Created';
		$data['pager'] = null;
		$criteria = $this->uri->segment(2);
		$key = $this->uri->segment(3);
		if ($criteria == 'page') {
			$page_index = (int)$key;
			$page_index < 0 ? $page_index=0 : $page_index=$page_index;
		}

		$initialSQL = " SELECT DISTINCT(TO_DATE (A.CREATED_DATE)) AS Current_datetime,A.LOUNGE_SETTINGS_ID, SUM (A.NUMBER_OF_ADULT_GUEST) AS T_ADULT,
			SUM (A.NUMBER_OF_UNDER_TWELVE) AS T_Child,SUM (A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE)AS total_guest,
			SUM (A.COMPLEMENTARY_ADULT_GUEST_NO) AS P_ADULT,  SUM (A.COMPLEMENTARY_CHILD_GUEST_NO) AS P_CHILD,
			SUM (A.NUMBER_OF_ADULT_GUEST - A.COMPLEMENTARY_ADULT_GUEST_NO)AS C_ADULT,
			SUM (A.NUMBER_OF_UNDER_TWELVE - A.COMPLEMENTARY_CHILD_GUEST_NO)AS C_CHILD,
			AVG (B.PER_COMPLEMENTARY_ADULT_COST) * SUM (A.NUMBER_OF_ADULT_GUEST) AS Total_Complementary_A_bill,
			AVG (B.PER_ON_PAYMENT_ADULT_COST) * SUM (A.COMPLEMENTARY_ADULT_GUEST_NO)AS Total_on_payment_A_bill,
			AVG (B.PER_COMPLEMENTARY_ADULT_COST) * SUM (A.NUMBER_OF_ADULT_GUEST)AS Total_Complementary_A_bill,
			AVG (B.PER_ON_PAYMENT_ADULT_COST) * SUM (A.COMPLEMENTARY_ADULT_GUEST_NO)AS Total_on_payment_A_bill,
			SUM (C.PRODUCT_TOTAL) AS total_product
			    FROM TBL_AIRPORT_LOUNGE A INNER JOIN TBL_LOUNGE_SETTINGS B ON A.HEAD_ID = B.LOUNGE_TYPE
			         LEFT OUTER JOIN TBL_PRODUCT_TRANSECTION C ON A.LOUNGE_ID = C.LOUNGE_ID
			         -- WHERE b.lounge_type = 10 AND
			         -- a.LOUNGE_SETTINGS_ID = b.LOUNGE_SETTING_ID
			-- GROUP BY TO_DATE (a.CREATED_DATE), A.LOUNGE_SETTINGS_ID
			";



	   	# filtering records
	    if( $this->input->post('filter') ){
				$result = $this->webspice->filter_generator(
				$TableName = 'A', 
				$InputField = array('HEAD_ID'), 
				$Keyword = array('IN_TIME','CLIENT_ID','CARD_NO', 'CLIENT_NAME', 'CARD_CATEGORY', 'CARD_TYPE', 'BRANCH_ID', 'NUMBER_OF_ADULT_GUEST', 'NUMBER_OF_UNDER_TWELVE', 'COMPLEMENTARY_ADULT_GUEST_NO', 'REMARKS', 'TBL_FLIGHT_INFO.FLIGHT_NAME'),
				$AdditionalWhere = ' a.LOUNGE_SETTINGS_ID = b.LOUNGE_SETTING_ID ',
				// $AdditionalWhere = null,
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

				$record = $this->db->query( substr($_SESSION['sql'], 0, stripos($_SESSION['sql'],'LIMIT')) );
				$data['get_record'] = $record->result_array();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('all_report/print_covered_area',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;

		# only for pager
		/*if( $criteria == 'page' ){
			if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
				$sql = $sql;
			}
			$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
			$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
			$sql = $sql . $limit;
		}

		# load all records
		if( !$this->input->post('filter') ){
			$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
			$count_data = $count_data->result();
			$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		}*/

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();



		if($this->input->post('filter')) {

			if( $this->input->post('HEAD_ID') == 0 ) {
				$data['get_record'] = $this->db->query("SELECT DISTINCT(TO_DATE (A.CREATED_DATE)) AS Current_datetime,A.LOUNGE_SETTINGS_ID, SUM (A.NUMBER_OF_ADULT_GUEST) AS T_ADULT,
			SUM (A.NUMBER_OF_UNDER_TWELVE) AS T_Child,SUM (A.NUMBER_OF_ADULT_GUEST + A.NUMBER_OF_UNDER_TWELVE)AS total_guest,
			SUM (A.COMPLEMENTARY_ADULT_GUEST_NO) AS P_ADULT,  SUM (A.COMPLEMENTARY_CHILD_GUEST_NO) AS P_CHILD,
			SUM (A.NUMBER_OF_ADULT_GUEST - A.COMPLEMENTARY_ADULT_GUEST_NO)AS C_ADULT,
			SUM (A.NUMBER_OF_UNDER_TWELVE - A.COMPLEMENTARY_CHILD_GUEST_NO)AS C_CHILD,
			AVG (B.PER_COMPLEMENTARY_ADULT_COST) * SUM (A.NUMBER_OF_ADULT_GUEST) AS Total_Complementary_A_bill,
			AVG (B.PER_ON_PAYMENT_ADULT_COST) * SUM (A.COMPLEMENTARY_ADULT_GUEST_NO)AS Total_on_payment_A_bill,
			AVG (B.PER_COMPLEMENTARY_ADULT_COST) * SUM (A.NUMBER_OF_ADULT_GUEST)AS Total_Complementary_A_bill,
			AVG (B.PER_ON_PAYMENT_ADULT_COST) * SUM (A.COMPLEMENTARY_ADULT_GUEST_NO)AS Total_on_payment_A_bill,
			SUM (C.PRODUCT_TOTAL) AS total_product
			    FROM TBL_AIRPORT_LOUNGE A INNER JOIN TBL_LOUNGE_SETTINGS B ON A.HEAD_ID = B.LOUNGE_TYPE
			         LEFT OUTER JOIN TBL_PRODUCT_TRANSECTION C ON A.LOUNGE_ID = C.LOUNGE_ID GROUP BY TO_DATE (a.CREATED_DATE), A.LOUNGE_SETTINGS_ID")->result();

				$data['filter_by'] = "Domestic & International Lounge";
			}
			else {
				$data['get_record'] = $result;
				$data['filter_by'] = $filter_by;
			}

		}
		else {
			$data['get_record'] = array();
			$data['filter_by'] = $filter_by;
		}

		

		$this->load->view('report/summary_of_airport_lounge_expense', $data);

	}

	public function branch_wise_airport_lounge_expense() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'branch_wise_airport_lounge_expense');
		$this->webspice->permission_verify('branch_wise_airport_lounge_expense');

		$this->load->database();
		$orderby = ' ';
		$groupby = " GROUP BY TO_DATE (a.CREATED_DATE),
         A.BRANCH_ID,
         A.CARD_CATEGORY,
         A.CARD_TYPE,
         A.CLIENT_NAME,
         A.CLIENT_ID,
         A.CARD_NO,
         A.NUMBER_OF_ADULT_GUEST,
         A.NUMBER_OF_UNDER_TWELVE,
         A.COMPLEMENTARY_ADULT_GUEST_NO,
         A.COMPLEMENTARY_CHILD_GUEST_NO,
         A.GUEST_ON_PAYMENT_ADULT,
         A.GUEST_ON_PAYMENT_CHILD,
         A.REMARKS ";
		$where = ' ';
		$page_index = 0;
		$no_of_record = 400;
		$limit = null;
		$filter_by = 'Last Created';
		$data['pager'] = null;
		$criteria = $this->uri->segment(2);
		$key = $this->uri->segment(3);
		if ($criteria == 'page') {
			$page_index = (int)$key;
			$page_index < 0 ? $page_index=0 : $page_index=$page_index;
		}

		$initialSQL = "   SELECT TO_DATE (a.CREATED_DATE) AS CREATED_DATE,
         A.BRANCH_ID,
         A.CARD_CATEGORY,
         A.CARD_TYPE,
         A.CLIENT_NAME,
         A.CLIENT_ID,
         A.CARD_NO,
         A.NUMBER_OF_ADULT_GUEST,
         A.NUMBER_OF_UNDER_TWELVE,
         A.NUMBER_OF_ADULT_GUEST+ A.NUMBER_OF_UNDER_TWELVE AS total_guest,
         A.COMPLEMENTARY_ADULT_GUEST_NO,
         A.COMPLEMENTARY_CHILD_GUEST_NO,
         A.COMPLEMENTARY_ADULT_GUEST_NO+A.COMPLEMENTARY_CHILD_GUEST_NO AS total_complementary_guest,
         A.NUMBER_OF_ADULT_GUEST-A.COMPLEMENTARY_ADULT_GUEST_NO as on_payment_adult_guest,
         A.NUMBER_OF_UNDER_TWELVE-A.COMPLEMENTARY_CHILD_GUEST_NO as on_payment_child_guest,
         A.GUEST_ON_PAYMENT_ADULT,
         A.GUEST_ON_PAYMENT_CHILD,
         SUM(B.PRODUCT_TOTAL) PRODUCT_TOTAL,
         A.REMARKS FROM TBL_AIRPORT_LOUNGE A left outer join TBL_PRODUCT_TRANSECTION B on A.LOUNGE_ID=B.LOUNGE_ID ";



	   	# filtering records
	    if( $this->input->post('filter') ){
				$result = $this->webspice->filter_generator(
				$TableName = 'A', 
				$InputField = array('HEAD_ID'), 
				$Keyword = array('IN_TIME','CLIENT_ID','CARD_NO', 'CLIENT_NAME', 'CARD_CATEGORY', 'CARD_TYPE', 'BRANCH_ID', 'NUMBER_OF_ADULT_GUEST', 'NUMBER_OF_UNDER_TWELVE', 'COMPLEMENTARY_ADULT_GUEST_NO', 'REMARKS', 'TBL_FLIGHT_INFO.FLIGHT_NAME'),
				// $AdditionalWhere = ' TBL_AIRPORT_LOUNGE.HEAD_ID=10 ',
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
				// dd("Hello World");
				if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
					$_SESSION['sql'] = $initialSQL . $where . $orderby;
					$_SESSION['filter_by'] = $filter_by;
				}

				$record = $this->db->query( $_SESSION['sql'] );										 		
				$data['get_record'] = $record->result();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('report/print_branch_wise_airport_lounge_expense',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		// dd($sql);

		# only for pager
		// if( $criteria == 'page' ){
		// 	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
		// 		$sql = $sql;
		// 	}
		// 	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
		// 	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
		// 	$sql = $sql . $limit;
		// }

		// # load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		// }

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();

		// dd($result);


		if($this->input->post('filter')) {

			if( $this->input->post('HEAD_ID') == 0 ) {
				$data['get_record'] = $this->db->query("SELECT TO_DATE (a.CREATED_DATE) AS CREATED_DATE,
			         A.BRANCH_ID,
			         A.CARD_CATEGORY,
			         A.CARD_TYPE,
			         A.CLIENT_NAME,
			         A.CLIENT_ID,
			         A.CARD_NO,
			         A.NUMBER_OF_ADULT_GUEST,
			         A.NUMBER_OF_UNDER_TWELVE,
			         A.NUMBER_OF_ADULT_GUEST+ A.NUMBER_OF_UNDER_TWELVE AS total_guest,
			         A.COMPLEMENTARY_ADULT_GUEST_NO,
			         A.COMPLEMENTARY_CHILD_GUEST_NO,
			         A.COMPLEMENTARY_ADULT_GUEST_NO+A.COMPLEMENTARY_CHILD_GUEST_NO AS total_complementary_guest,
			         A.NUMBER_OF_ADULT_GUEST-A.COMPLEMENTARY_ADULT_GUEST_NO as on_payment_adult_guest,
			         A.NUMBER_OF_UNDER_TWELVE-A.COMPLEMENTARY_CHILD_GUEST_NO as on_payment_child_guest,
			         A.GUEST_ON_PAYMENT_ADULT,
			         A.GUEST_ON_PAYMENT_CHILD,
			         SUM(B.PRODUCT_TOTAL) PRODUCT_TOTAL,
			         A.REMARKS
			         FROM TBL_AIRPORT_LOUNGE A left outer join TBL_PRODUCT_TRANSECTION B on A.LOUNGE_ID=B.LOUNGE_ID
			         GROUP BY TO_DATE (a.CREATED_DATE),
			         A.BRANCH_ID,
			         A.CARD_CATEGORY,
			         A.CARD_TYPE,
			         A.CLIENT_NAME,
			         A.CLIENT_ID,
			         A.CARD_NO,
			         A.NUMBER_OF_ADULT_GUEST,
			         A.NUMBER_OF_UNDER_TWELVE,
			         A.COMPLEMENTARY_ADULT_GUEST_NO,
			         A.COMPLEMENTARY_CHILD_GUEST_NO,
			         A.GUEST_ON_PAYMENT_ADULT,
			         A.GUEST_ON_PAYMENT_CHILD,
			         A.REMARKS")->result();

				// $data['filter_by'] = "Domestic & International Lounge";
				$data['filter_by'] = 'both';
			}
			else {
				$data['get_record'] = $result;
				// $data['area_type'] = count($result) ? $result[0]->AREA_TYPE : null;
				$data['filter_by'] = $filter_by;
			}

		}
		else {
			// $data['get_record'] = $result;
			$data['get_record'] = array();
			// $data['area_type'] = count($result) ? $result[0]->AREA_TYPE : null;
			$data['filter_by'] = $filter_by;
		}



		$this->load->view('report/branch_wise_airport_lounge_expense', $data);

	}
	/* end airport report */



	/* start merchant expenditure report */
	public function details_merchant_expense() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'details_merchant_expense');
		$this->webspice->permission_verify('details_merchant_expense');

		$this->load->database();
		$orderby = ' ';
		$groupby = "  ";
		$where = ' WHERE TBL_MERCHANT_TRANSECTION.STATUS = 7 ';
		$page_index = 0;
		$no_of_record = 400;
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

				$record = $this->db->query( substr($_SESSION['sql'], 0, stripos($_SESSION['sql'],'LIMIT')) );
				$data['get_record'] = $record->result_array();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('all_report/print_covered_area',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		// dd($sql);

		# only for pager
		// if( $criteria == 'page' ){
		// 	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
		// 		$sql = $sql;
		// 	}
		// 	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
		// 	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
		// 	$sql = $sql . $limit;
		// }

		// # load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		// }

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();

		// dd($result);


		if($this->input->post('filter')) {

			// if( $this->input->post('HEAD_ID') == 0 ) {
			// 	$data['get_record'] = $this->db->query("SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID")->result();

			// 	$data['filter_by'] = "Domestic & International Lounge";
			// }
			// else {
				$data['get_record'] = $result;
				$data['filter_by'] = $filter_by;
			// }

		}
		else {
			$data['get_record'] = array();
			$data['filter_by'] = $filter_by;
		}

		$this->load->view('report/details_merchant_expense', $data);

	}

	public function summary_of_merchant_expense() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'summary_of_merchant_expense');
		$this->webspice->permission_verify('summary_of_merchant_expense');

		$this->load->database();
		$orderby = ' ';
		// $groupby = " GROUP BY TO_DATE (a.CREATED_DATE), A.LOUNGE_SETTINGS_ID ";
		$groupby = " GROUP BY A.MERCHANT_ID, A.OFFER_ID, TO_DATE (A.CREATED_DATE)) SUM_MERCHANT 
					INNER JOIN TBL_MERCHANT ON SUM_MERCHANT.MERCHANT_ID = TBL_MERCHANT.MERCHANT_ID) SUM_OFFER
					INNER JOIN TBL_MERCHANT_OFFER ON SUM_OFFER.OFFER_ID= TBL_MERCHANT_OFFER.OFFER_ID ";
		$where = ' ';
		$page_index = 0;
		$no_of_record = 400;
		$limit = null;
		$filter_by = 'Last Created';
		$data['pager'] = null;
		$criteria = $this->uri->segment(2);
		$key = $this->uri->segment(3);
		if ($criteria == 'page') {
			$page_index = (int)$key;
			$page_index < 0 ? $page_index=0 : $page_index=$page_index;
		}

		$initialSQL = " SELECT SUM_OFFER.*,TBL_MERCHANT_OFFER.OFFER_NAME FROM(
			SELECT SUM_MERCHANT.*,TBL_MERCHANT.MERCHANT_NAME FROM(
			  SELECT TO_DATE (A.CREATED_DATE) AS CREATED_DATE,
			         A.MERCHANT_ID,
			         A.OFFER_ID,
			         SUM (A.AMOUNT) AS TOTAL_AMOUNT,
			         SUM (A.SHARE_OF_BANK) AS TOTAL_SHARE_OF_BANK,
			         SUM (A.SHARE_OF_MERCHANT) AS TOTAL_SHARE_OF_MERCHANT
			    FROM TBL_MERCHANT_TRANSECTION A
			";



	   	# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'A', 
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

				$record = $this->db->query( substr($_SESSION['sql'], 0, stripos($_SESSION['sql'],'LIMIT')) );
				$data['get_record'] = $record->result_array();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('all_report/print_covered_area',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;

		# only for pager
		/*if( $criteria == 'page' ){
			if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
				$sql = $sql;
			}
			$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
			$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
			$sql = $sql . $limit;
		}

		# load all records
		if( !$this->input->post('filter') ){
			$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
			$count_data = $count_data->result();
			$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		}*/

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();

		// dd($result);



		if($this->input->post('filter')) {
				$data['get_record'] = $result;
				$data['filter_by'] = $filter_by;			
		}
		else {
			$data['get_record'] = array();
			$data['filter_by'] = $filter_by;
		}

		

		$this->load->view('report/summary_of_merchant_expense', $data);

	}

	public function branch_wise_merchant_expense() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'branch_wise_merchant_expense');
		$this->webspice->permission_verify('branch_wise_merchant_expense');

		$this->load->database();
		$orderby = ' ORDER BY TBL_MERCHANT_TRANSECTION.BRANCH_ID ';
		$groupby = "  ";
		$where = ' WHERE TBL_MERCHANT_TRANSECTION.STATUS = 7 ';
		$page_index = 0;
		$no_of_record = 400;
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
			$InputField = array('MERCHANT_ID', 'BRANCH_ID'), 
			$Keyword = array('TBL_MERCHANT.MERCHANT_NAME', 'TBL_MERCHANT_OFFER.OFFER_NAME', 'CARD_HOLDER_NAME', 'CLIENT_ID', 'CARD_NO', 'AMOUNT', 'SHARE_OF_BANK', 'SHARE_OF_MERCHANT', 'BRANCH_ID', 'CREATED_DATE'),
			$AdditionalWhere = ' TBL_MERCHANT_TRANSECTION.STATUS = 7 ',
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

				$record = $this->db->query( substr($_SESSION['sql'], 0, stripos($_SESSION['sql'],'LIMIT')) );
				$data['get_record'] = $record->result_array();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('all_report/print_covered_area',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		// dd($sql);

		# only for pager
		// if( $criteria == 'page' ){
		// 	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
		// 		$sql = $sql;
		// 	}
		// 	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
		// 	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
		// 	$sql = $sql . $limit;
		// }

		// # load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		// }

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();

		// dd($result);


		if($this->input->post('filter')) {

			// if( $this->input->post('HEAD_ID') == 0 ) {
			// 	$data['get_record'] = $this->db->query("SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID")->result();

			// 	$data['filter_by'] = "Domestic & International Lounge";
			// }
			// else {
				$data['get_record'] = $result;
				$data['filter_by'] = $filter_by;
			// }

		}
		else {
			$data['get_record'] = array();
			$data['filter_by'] = $filter_by;
		}

		$this->load->view('report/branch_wise_merchant_expense', $data);

	}
	/* end merchat expenditure report */



	/* start card personalization report */
	public function details_card_presonalization_expense() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'details_card_presonalization_expense');
		$this->webspice->permission_verify('details_card_presonalization_expense');

		$this->load->database();
		$orderby = ' ';
		$groupby = "  ";
		$where = ' WHERE TBL_CARD_PERSONALIZATION.STATUS = 7 ';
		$page_index = 0;
		$no_of_record = 400;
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



		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_CARD_PERSONALIZATION', 
			$InputField = array('HEAD_ID'), 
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

				$record = $this->db->query( substr($_SESSION['sql'], 0, stripos($_SESSION['sql'],'LIMIT')) );
				$data['get_record'] = $record->result_array();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('all_report/print_covered_area',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		// dd($sql);

		# only for pager
		// if( $criteria == 'page' ){
		// 	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
		// 		$sql = $sql;
		// 	}
		// 	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
		// 	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
		// 	$sql = $sql . $limit;
		// }

		// # load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		// }

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();

		// dd($result);


		if($this->input->post('filter')) {

			// if( $this->input->post('HEAD_ID') == 0 ) {
			// 	$data['get_record'] = $this->db->query("SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID")->result();

			// 	$data['filter_by'] = "Domestic & International Lounge";
			// }
			// else {
				$data['get_record'] = $result;
				$data['filter_by'] = $filter_by;
			// }

		}
		else {
			$data['get_record'] = array();
			$data['filter_by'] = $filter_by;
		}
		/*$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;*/

		$this->load->view('report/details_card_presonalization_expense', $data);

	}


	public function summary_of_card_personalization_expense() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'summary_of_card_personalization_expense');
		$this->webspice->permission_verify('summary_of_card_personalization_expense');

		$this->load->database();
		$orderby = ' ';
		$groupby = " GROUP BY TO_DATE(A.CREATED_DATE),HEAD_ID) SUM_CARD INNER JOIN TBL_HEAD ON SUM_CARD.HEAD_ID=TBL_HEAD.HEAD_ID ";
		// $where = ' WHERE TBL_CARD_PERSONALIZATION.STATUS = 7 ';
		$where = '  ';
		$page_index = 0;
		$no_of_record = 400;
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
			SELECT SUM_CARD.*,TBL_HEAD.HEAD_TITLE FROM 
			(SELECT TO_DATE(A.CREATED_DATE) as created_date,HEAD_ID,COUNT( CLIENT_ID) AS total_card_no,COUNT(DISTINCT BRANCH_ID) AS total_branch_no,SUM(AMOUNT) as total_amount  FROM TBL_CARD_PERSONALIZATION A
		";



		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'A', 
			$InputField = array('HEAD_ID'), 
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

				$record = $this->db->query( substr($_SESSION['sql'], 0, stripos($_SESSION['sql'],'LIMIT')) );
				$data['get_record'] = $record->result_array();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('all_report/print_covered_area',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		// dd($sql);

		# only for pager
		// if( $criteria == 'page' ){
		// 	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
		// 		$sql = $sql;
		// 	}
		// 	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
		// 	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
		// 	$sql = $sql . $limit;
		// }

		// # load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		// }

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();

		// dd($result);


		if($this->input->post('filter')) {

			// if( $this->input->post('HEAD_ID') == 0 ) {
			// 	$data['get_record'] = $this->db->query("SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID")->result();

			// 	$data['filter_by'] = "Domestic & International Lounge";
			// }
			// else {
				$data['get_record'] = $result;
				$data['filter_by'] = $filter_by;
			// }

		}
		else {
			$data['get_record'] = array();
			$data['filter_by'] = $filter_by;
		}
		/*$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;*/

		$this->load->view('report/summary_of_card_personalization_expense', $data);

	}

	public function branch_wise_card_personalization_expense() {

		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'branch_wise_card_personalization_expense');
		$this->webspice->permission_verify('branch_wise_card_personalization_expense');

		$this->load->database();
		$orderby = ' ';
		$groupby = " GROUP BY to_date(A.created_date),BRANCH_ID,HEAD_ID,A.CLIENT_ID,A.CARD_NUMBER,A.CLIENT_NAME,A.AMOUNT order by A.branch_id) Branch inner join TBL_HEAD B on Branch.branch_id= B.head_id ";
		// $where = ' WHERE TBL_CARD_PERSONALIZATION.STATUS = 7 ';
		$where = '  ';
		$page_index = 0;
		$no_of_record = 400;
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
			select Branch.*,B.HEAD_TITLE as branch_name from (SELECT to_date(A.created_date) as created_date,A.BRANCH_ID,HEAD_ID,A.CLIENT_ID,A.CARD_NUMBER,A.CLIENT_NAME,A.AMOUNT FROM TBL_CARD_PERSONALIZATION A
		";



		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'A', 
			$InputField = array('HEAD_ID'), 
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

				$record = $this->db->query( substr($_SESSION['sql'], 0, stripos($_SESSION['sql'],'LIMIT')) );
				$data['get_record'] = $record->result_array();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('all_report/print_covered_area',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		// dd($sql);

		# only for pager
		// if( $criteria == 'page' ){
		// 	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
		// 		$sql = $sql;
		// 	}
		// 	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
		// 	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
		// 	$sql = $sql . $limit;
		// }

		// # load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		// }

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();

		// dd($result);


		if($this->input->post('filter')) {

			// if( $this->input->post('HEAD_ID') == 0 ) {
			// 	$data['get_record'] = $this->db->query("SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID")->result();

			// 	$data['filter_by'] = "Domestic & International Lounge";
			// }
			// else {
				$data['get_record'] = $result;
				$data['filter_by'] = $filter_by;
			// }

		}
		else {
			$data['get_record'] = array();
			$data['filter_by'] = $filter_by;
		}
		/*$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;*/

		$this->load->view('report/branch_wise_card_personalization_expense', $data);

	}


	public function total_expenditure() {
		$url_prefix = $this->webspice->settings()->site_url_prefix;
		$this->webspice->user_verify($url_prefix.'login', $url_prefix.'total_expenditure');
		$this->webspice->permission_verify('total_expenditure');

		$ge = $this->db->query("SELECT TO_DATE(TBL_TRANSACTION_SUMMARY.CREATED_DATE) AS GE_DATE,SUM(TBL_TRANSACTION_SUMMARY.AMOUNT) AS GE from TBL_TRANSACTION_SUMMARY GROUP BY TO_DATE(TBL_TRANSACTION_SUMMARY.CREATED_DATE)")->result();
		$me = $this->db->query("SELECT TO_DATE(TBL_MERCHANT_TRANSECTION.CREATED_DATE) AS ME_DATE,SUM(TBL_MERCHANT_TRANSECTION.AMOUNT) AS ME from TBL_MERCHANT_TRANSECTION GROUP BY TO_DATE(TBL_MERCHANT_TRANSECTION.CREATED_DATE)")->result();
		$cp = $this->db->query("SELECT TO_DATE(TBL_CARD_TRANSECTIONS.CREATED_DATE) AS CP_DATE,SUM(TBL_CARD_TRANSECTIONS.AMOUNT) AS CP from TBL_CARD_TRANSECTIONS GROUP BY TO_DATE(TBL_CARD_TRANSECTIONS.CREATED_DATE)")->result();
		$ald = $this->db->query("SELECT TO_DATE (TBL_AIRPORT_LOUNGE.CREATED_DATE) AS ALD_DATE,
						         SUM (
						              TBL_AIRPORT_LOUNGE.COMPLEMENTARY_ADULT_GUEST_NO * TBL_LOUNGE_SETTINGS.PER_COMPLEMENTARY_ADULT_COST
						            + TBL_AIRPORT_LOUNGE.COMPLEMENTARY_CHILD_GUEST_NO * TBL_LOUNGE_SETTINGS.PER_COMPLEMENTARY_CHILD_COST )
						            AS ALD
						    FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_LOUNGE_SETTINGS ON TBL_AIRPORT_LOUNGE.HEAD_ID=TBL_LOUNGE_SETTINGS.LOUNGE_TYPE
						   WHERE TBL_AIRPORT_LOUNGE.HEAD_ID = 10
						GROUP BY TO_DATE (TBL_AIRPORT_LOUNGE.CREATED_DATE)")->result();
		$ali = $this->db->query("SELECT TO_DATE (TBL_AIRPORT_LOUNGE.CREATED_DATE) AS ALI_DATE,
						         SUM (
						              TBL_AIRPORT_LOUNGE.COMPLEMENTARY_ADULT_GUEST_NO * TBL_LOUNGE_SETTINGS.PER_COMPLEMENTARY_ADULT_COST
						            + TBL_AIRPORT_LOUNGE.COMPLEMENTARY_CHILD_GUEST_NO * TBL_LOUNGE_SETTINGS.PER_COMPLEMENTARY_CHILD_COST )
						            AS ALI
						    FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_LOUNGE_SETTINGS ON TBL_AIRPORT_LOUNGE.HEAD_ID=TBL_LOUNGE_SETTINGS.LOUNGE_TYPE
						   WHERE TBL_AIRPORT_LOUNGE.HEAD_ID = 10
						GROUP BY TO_DATE (TBL_AIRPORT_LOUNGE.CREATED_DATE)")->result();

		$merge_array = array_merge($ge, $me, $cp, $ald, $ali);
		$new_array = array();
		/*for($i=0; $i<count($merge_array); $i++) {

		}*/
		// dd($merge_array);
		// dd($merge_array[0]->GE_DATE);
		// dd(count($merge_array));
		for($i=0; $i<count($merge_array); $i++) {
			// echo count($merge_array[$i]->GE) . '<br />';
			/*if(isset($merge_array[$i]->GE_DATE) && isset($merge_array[$i]->GE)) {
				$new_array[$merge_array[$i]->GE_DATE] = $merge_array[$i]->GE;
			}*/

			if(isset($merge_array[$i]->GE_DATE) && isset($merge_array[$i]->GE)) {
				$new_array[] = $merge_array[$i]->GE_DATE;
			}

			if(isset($merge_array[$i]->ME_DATE) && isset($merge_array[$i]->ME)) {
				$new_array[] = $merge_array[$i]->ME_DATE;
			}

			if(isset($merge_array[$i]->CP_DATE) && isset($merge_array[$i]->CP)) {
				$new_array[] = $merge_array[$i]->CP_DATE;
			}

			if(isset($merge_array[$i]->ALD_DATE) && isset($merge_array[$i]->ALD)) {
				$new_array[] = $merge_array[$i]->ALD_DATE;
			}

			if(isset($merge_array[$i]->ALI_DATE) && isset($merge_array[$i]->ALI)) {
				$new_array[] = $merge_array[$i]->ALI_DATE;
			}
		}
		$all_dates = array_unique($new_array);
		
		// dd($merge_array);
		$my_data = array();
		foreach($all_dates as $x) {
			for($j=0; $j<count($merge_array); $j++) {
				
				if(isset($merge_array[$j]->GE_DATE)) {
					if($x == $merge_array[$j]->GE_DATE) {
						$my_data[] = $merge_array[$j]->GE;
					}
				}

			}

			/*foreach($merge_array as $k => $v) {
				echo "<pre>";
				print_r($v);
			}*/
		}
		// die();
		dd($my_data);
		die();


		$this->load->database();
		$orderby = ' order by TBL_TRANSANTION_DETAILS.BRANCH_ID ';
		$groupby = null;
		// $where = ' WHERE TBL_CARD_PERSONALIZATION.STATUS = 7 ';
		$where = ' WHERE TBL_TRANSANTION_DETAILS.BRANCH_ID is not null ';
		$page_index = 0;
		$no_of_record = 400;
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
			SELECT TBL_TRANSANTION_DETAILS.*,TBL_TRANSACTION_SUMMARY.HEAD_ID,TBL_TRANSACTION_SUMMARY.REMARKS ,TBL_HEAD.HEAD_TITLE,TBL_BRANCH.BRANCH_NAME,
                        TBL_DISTRIBUTION.SUBHEAD,TBL_SHARE_CENTER.SHARE_CENTER_NAME
                        FROM TBL_TRANSANTION_DETAILS INNER JOIN TBL_TRANSACTION_SUMMARY on TBL_TRANSACTION_SUMMARY.TRANSACTION_ID= TBL_TRANSANTION_DETAILS.TRANSACTION_ID
                        INNER JOIN TBL_HEAD ON TBL_TRANSACTION_SUMMARY.HEAD_ID=TBL_HEAD.HEAD_ID 
                        LEFT JOIN TBL_BRANCH ON TBL_BRANCH.BRANCH_ID=TBL_TRANSANTION_DETAILS.BRANCH_ID
                        INNER JOIN TBL_DISTRIBUTION ON TBL_DISTRIBUTION.ID=TBL_TRANSANTION_DETAILS.DISTRIBUTION_ID
                        LEFT JOIN TBL_SHARE_CENTER ON TBL_SHARE_CENTER.SHARE_CENTER_ID=TBL_DISTRIBUTION.SUBHEAD
		";



		# filtering records
		if( $this->input->post('filter') ){
			$result = $this->webspice->filter_generator(
			$TableName = 'TBL_TRANSANTION_DETAILS', 
			$InputField = array('BRANCH_ID'), 
			$Keyword = array('TBL_BRANCH.BRANCH_NAME','TBL_HEAD.HEAD_TITLE'),
			$AdditionalWhere = ' TBL_TRANSANTION_DETAILS.BRANCH_ID is not null ',
			$DateBetween = array('CREATED_DATE','date_from','date_end')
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

				$record = $this->db->query( substr($_SESSION['sql'], 0, stripos($_SESSION['sql'],'LIMIT')) );
				$data['get_record'] = $record->result_array();
				$data['filter_by'] = $_SESSION['filter_by'];

				$this->load->view('report/branch_wise_transaction_report',$data);
				return false;
			break;	
		}

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;
		// dd($sql);

		# only for pager
		// if( $criteria == 'page' ){
		// 	if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
		// 		$sql = $sql;
		// 	}
		// 	$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
		// 	$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
		// 	$sql = $sql . $limit;
		// }

		// # load all records
		// if( !$this->input->post('filter') ){
		// 	$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
		// 	$count_data = $count_data->result();
		// 	$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'manage_course/page/', 10 );
		// }

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql);
		$result = $result->result();

		// dd($result);


		if($this->input->post('filter')) {

			// if( $this->input->post('HEAD_ID') == 0 ) {
			// 	$data['get_record'] = $this->db->query("SELECT TBL_AIRPORT_LOUNGE.*, TBL_FLIGHT_INFO.FLIGHT_NAME FROM TBL_AIRPORT_LOUNGE INNER JOIN TBL_FLIGHT_INFO ON TBL_AIRPORT_LOUNGE.FLIGHT_ID = TBL_FLIGHT_INFO.FLIGHT_ID")->result();

			// 	$data['filter_by'] = "Domestic & International Lounge";
			// }
			// else {
				$data['get_record'] = $result;
				$data['filter_by'] = $filter_by;
			// }

		}
		else {
			$data['get_record'] = array();
			$data['filter_by'] = $filter_by;
		}

		$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;
		$this->load->view('report/branch_wise_transaction_report', $data);

	}

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
?>