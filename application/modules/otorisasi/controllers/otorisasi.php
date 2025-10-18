<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Otorisasi extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mmaster');
		$this->load->model('motorisasi');
		//$this->load->library('datatables');
		$this->load->library('template');
		$this->load->library('enc');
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
		//print_r($data['getMenu']);die;
		$this->template->load('template', 'dashboard',$data);
		//$this->load->view('dashboard',$data);
	}
	
	public function data_otorisasi(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getParameter'] = $this->motorisasi->mParameterOtorisasi();
		$this->template->load('template', 'data_otorisasi',$data);
	}	
	
	public function list_otorisasi(){
		$cari = $this->input->post("cari");
		$uri1 = $this->uri->segment(1);
		$uri2 = $this->uri->segment(2);
		$gabungUri = $uri1.'/'.$uri2;
		$S_KETERANGAN = "Submit data via browser ".$gabungUri;
		if($_POST){
			$N_ID_PARAMETER = $this->input->post('N_ID_PARAMETER');
			// Jika 1 adalah Pendaftaran
			if($N_ID_PARAMETER == 1){
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['list_otorisasi'] = $this->motorisasi->mList_otorisasi();
				$this->template->load('template', 'list_pencarian_otorisasi',$data);
			// Jika 2 adalah Perubahan
			}else{
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['list_otorisasi'] = $this->motorisasi->mList_perubahan();
				$this->template->load('template', 'list_pencarian_perubahan',$data);
			}
		}else{
			$this->mmaster->msimpan_fraud($S_KETERANGAN);
			// Jika submit data via browser langsung saja lempar ke function untuk log out
			redirect('login/do_logout');
		}
	}
	
	public function approve_otorisasi_pendaftaran(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		//$data['list_otorisasi'] = $this->motorisasi->mList_otorisasi();
		$this->motorisasi->mapprove_otorisasi_pendaftaran();
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
			<div class="alert alert-success">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				<h4>Succes</h4>
				Otorisasi Berhasil Dilakukan</div>			
		</div>
		');
		redirect('otorisasi/data_otorisasi');	
	}
	
	
	public function detail_perubahan($N_ID_NASABAH_SMS){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		//$data['detail_perubahan'] = $this->motorisasi->mdetail_perubahan($N_ID_NASABAH_SMS);
		// setelah diubah
		$data['detail_perubahan_baru'] = $this->motorisasi->new_mdetail_perubahan($N_ID_NASABAH_SMS);
		//$data['detail_perubahan2'] = $this->motorisasi->mdetail_perubahan2($N_ID_NASABAH_SMS);
		// sebelum diubah
		$data['detail_perubahan_lama'] = $this->motorisasi->new_mdetail_perubahan2($N_ID_NASABAH_SMS);
		$this->template->load('template', 'detail_perubahan',$data);
	}
	
	public function approve_otorisasi_perubahan(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		//$data['list_otorisasi'] = $this->motorisasi->mList_otorisasi();
		$this->motorisasi->mapprove_otorisasi_perubahan();
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
			<div class="alert alert-success">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				<h4>Succes</h4>
				Perubahan Data Telah Berhasil</div>			
		</div>
		');
		redirect('otorisasi/data_otorisasi');	
	}
	
	public function setujui_perubahan(){
		$proses = $this->input->post('proses');
		$this->motorisasi->msetujui_perubahan();
		
		if($proses == "approve_otorisasi"){
			$this->session->set_flashdata('message', 
			'<div class="row-fluid">
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					<h4>Succes</h4>
					Perubahan Data Telah Berhasil</div>			
			</div>
			');
		}else{
			$this->session->set_flashdata('message', 
			'<div class="row-fluid">
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					<h4>Succes</h4>
					Perubahan Data Telah Ditolak</div>			
			</div>
			');
		}
		
		redirect('otorisasi/data_otorisasi');	
	}
	
	
	
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */