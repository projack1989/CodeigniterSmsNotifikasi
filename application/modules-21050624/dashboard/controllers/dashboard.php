<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mmaster');
		//$this->load->library('datatables');
		$this->load->library('template');
		$this->load->helper('dinamis_menu_helper');
		//if (!$this->input->is_cli_request()) show_error('Direct access is not allowed');
		//$this->load->model('login_model');
		// proteksi untuk cek session
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}
	
	public function index()
	{
		$GROUP_NAME = $this->session->userdata('GROUP_NAME');
		//print_r($GROUP_NAME);die;
		if($GROUP_NAME == "DACON"){
			redirect('acl/acl_dacon/');
		}else{
			$data['getMenu'] = $this->mmenu->mgetMenu();
			//print_r($data['getMenu']);die;
			$this->template->load('template', 'dashboard',$data);
			//$this->load->view('dashboard',$data);
		}
	}
	
	public function test_template()
	{
		//$data['getMenu'] = $this->mmenu->mgetMenu();
		$this->load->view('test_template');
		//$this->load->view('dashboard',$data);
	}
	
	public function test(){
		$length = '12';

		//generate a random id. Encrypt it and set it as $random
		$random = crypt(uniqid(rand(),1)); 

		//if you want to remove any slashes
		$random_no_slashes = strip_tags(stripslashes($random));

		//remove any . and or reversing the string
		$random_id = str_replace(".","",$random_no_slashes); 
		$random_final = strrev(str_replace("/","",$random_id));

		//take the first 10 characters from $random_final
		$random_use = substr($random_final,0,$length); 
		echo $random_use;
	}
	
	public function testJson(){
		
			// ini testing baca data Json untuk keperluan reversal
			//$url ="http://203.190.243.248/20150325.json";
			$obj ="http://203.190.243.248/20150410.json";
			//$data = $this->curl->simple_get($url);
			//$api = file_get_contents($url);
			//$obj = json_decode($api);
			$this->mmaster->mtestJson($obj);
			//print_r($obj);
		
	}
	
	public function cobaPanggil(){
		echo"hello world";
	}
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */