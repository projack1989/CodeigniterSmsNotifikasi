<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Acl extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mmaster');
		$this->load->model('macl');
		$this->load->library('datatables');
		$this->load->library('template');
		$this->load->helper('dinamis_menu_helper');
		//$this->load->model('login_model');
		// proteksi untuk cek session
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}
	
	public function index()
	{
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getGroupUser'] = $this->mmaster->mgetGroupUser();
		$this->template->load('template', 'acl', $data);
		//$this->load->view('acl',$data);
	}
	
	public function acl_dacon()
	{
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getGroupUser'] = $this->mmaster->macl_dacon();
		$this->template->load('template', 'acl_dacon', $data);
		//$this->load->view('acl',$data);
	}
	
	public function detail_acl($Group_NAME)
	{
		$data['Group_NAME'] = $Group_NAME;
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getGroupUser'] = $this->mmaster->mgetGroupUser();
		$data['getAllMenu'] = $this->macl->mgetAllMenu();
		$this->template->load('template', 'detail_acl', $data);
		//$this->load->view('detail_acl',$data);
	}
	
	public function simpan_setting_acl(){
		$Group_NAME = $this->input->post('Group_NAME');
		$this->macl->msimpan_setting_acl();
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
                        <div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
                            <h4>Success</h4>
                        	Berhasil Ubah Hak Akses</div>
                        	
                    </div>
		');
		redirect('acl/detail_acl/'.$Group_NAME);
	}
	
	public function simpan_setting_acl_sub_menu(){
		$Group_NAME = $this->input->post('Group_NAME');
		$this->macl->msimpan_setting_acl_sub_menu();
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
                        <div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
                            <h4>Success</h4>
                        	Berhasil Ubah Hak Akses</div>
                        	
                    </div>
		');
		redirect('acl/detail_acl/'.$Group_NAME);
	}
	
	
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */