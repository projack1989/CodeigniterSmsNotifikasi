<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Pemeliharaan extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mmaster');
		$this->load->model('mpemeliharaan');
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
	
	public function daftar_pemeliharaan(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['mgetPilihanTransaksi'] = $this->mmaster->mgetPilihanTransaksi();
		$data['mGetNominalTransaksi'] = $this->mmaster->mGetNominalTransaksi();
		$this->template->load('template', 'daftar_pemeliharaan',$data);
		//$this->load->view('dashboard',$data);
	}
	
	public function hasil_pencarian(){
		$proses = $this->input->post("proses");
		
		// cek dulu cari data via Submit button atau tidak
		if($_POST){
			// kalo udah yakin submit via button cek lagi User mau cari data lagi berdasarkan No Rekening atau mau daftarkan berdasarkan Nomor Rekening
			// kalo mau cari lagi berdasarkan Nomor Rekening yang lain jalankan proses ini
			if($proses == "cek"){
				$ACCTNO = $this->input->post('ACCTNO');
				$encodeACCTNO = $this->enc->fogit($ACCTNO);
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['getDetail'] = $this->mpemeliharaan->mhasil_pencarian($encodeACCTNO);
				$data['getDetailAll'] = $this->mpemeliharaan->getDetailAll($encodeACCTNO);
				$data['getSudahDidaftarkan'] = $this->mpemeliharaan->mgetSudahDidaftarkan($encodeACCTNO);
				$data['getHpTerdaftar'] = $this->mpemeliharaan->mgetHpTerdaftar($encodeACCTNO);
				///$data = $this->mpemeliharaan->mgetHpTerdaftar($encodeACCTNO);
				//print_r($data['getHpTerdaftar']);die;
				$data['mgetPilihanTransaksi'] = $this->mmaster->mgetPilihanTransaksi();
				$data['mGetNominalTransaksi'] = $this->mmaster->mGetNominalTransaksi();
				$this->template->load('template', 'hasil_pencarian',$data);
			// tapi klo User tekan tombol daftar maka jalankan proses di bawah ini
			}else{
				//echo"daftar";die;
				$this->mpemeliharaan->mdaftarsmsnotifikasi();
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Succes</h4>
									Berhasil daftarkan SMS Notifikasi</div>
									
							</div>
				');
				redirect('pemeliharaan/daftar_pemeliharaan');
			}
		// kalo enggak lari ke sini dan kasih peringatan jangan coba-coba
		}else{
			$this->session->set_flashdata('message', 
			'<div class="row-fluid">
							<div class="alert alert-danger">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								<h4>Peringatan !!!</h4>
								Jangan Submit via Browser</div>
								
						</div>
			');
			redirect('pemeliharaan/daftar_pemeliharaan');
		}
	}
	
	
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */