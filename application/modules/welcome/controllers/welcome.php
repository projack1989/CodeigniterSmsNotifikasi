<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Welcome extends MX_Controller {
	
	function __construct(){
		/* Ini fungsi untuk menjaga agar function2 di bawah ini tidak bisa dijalankan via Browser dan hanya bisa lewat CMD 
		if (isset($_SERVER['REMOTE_ADDR'])) {
            die('Command Line Only!');
        }*/
		
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mmaster');
		$this->load->library('template');
		$this->load->helper('dinamis_menu_helper');
	}
	
	public function index(){
		echo"hello";
	}
	
	public function cronReversal(){
		$obj ="http://203.190.243.248/20150410.json";
		$this->mmaster->mcronReversal($obj);
	}
	
	public function createJson(){
		echo"hello";
	}
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */