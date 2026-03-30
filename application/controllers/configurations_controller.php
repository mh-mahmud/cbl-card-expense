
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class configurations_controller extends CI_Controller {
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

	
	// code for product
	public function create_product($data=null) {
		$this->load->view('configurations/create_product', $data);

	}
	public function manage_products($data=null) {
		$this->load->view('configurations/manage_products', $data);

	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
?>