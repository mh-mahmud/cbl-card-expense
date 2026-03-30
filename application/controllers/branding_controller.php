<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class branding_controller extends CI_Controller {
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
	public function create_branding_expenditure($data=null) {
		$this->load->view('branding/create_branding_expenditure', $data);
	}
	public function manage_branding_expenditure($data=null) {
		$this->load->view('branding/manage_branding_expenditure', $data);
	}
	public function create_branding_head($data=null) {
		$this->load->view('branding/create_branding_head', $data);
	}
	public function manage_branding_head($data=null) {
		$this->load->view('branding/manage_branding_head', $data);
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
?>