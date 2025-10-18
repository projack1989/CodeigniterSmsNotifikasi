<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -  
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
		$this->load->view('welcome_message');
	}
	
	public function satu(){
		$this->load->view('bootstrap-1');
	}
	
	public function dua(){
		$this->load->view('bootstrap-2');
	}
	
	public function tiga(){
		$this->load->view('bootstrap-3');
	}
	
	public function empat(){
		$this->load->view('bootstrap-4');
	}
	
	public function lima(){
		$this->load->view('bootstrap-5');
	}
	
	public function enam(){
		$this->load->view('bootstrap-6');
	}
	
	
	
	
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */