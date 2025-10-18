<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Billpayment extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mbillpayment');
		$this->load->library('form_validation');;
		$this->load->library('template');
		$this->load->helper('dinamis_menu_helper');
		$this->load->library('enc');
		//if (!$this->input->is_cli_request()) show_error('Direct access is not allowed');
		//$this->load->model('login_model');
		// proteksi untuk cek session
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}
	
	public function index(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getBiller'] = $this->mbillpayment->mGetBiller();
		$this->template->load('template', 'daftar_billpayment',$data);
	}
	
	public function cari_detail_nasabah(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		// cek dulu jumlah angka NO_REK_PENDEBETAN
		$strlenNO_REK_PENDEBETAN = strlen($NO_REK_PENDEBETAN);
		// ini untuk ambil 5 angka dari kiri
		$subStrNoRekPendebetan = substr($NO_REK_PENDEBETAN,0,5);
		
		// jika NO_REK_PENDEBETAN cuma 10 angka maka tambahkan 10000 / 20000 sesuai dengan 5 digit pertama dari NO_REK_PENDEBETAN
		if($strlenNO_REK_PENDEBETAN == '10'){
			if($subStrNoRekPendebetan =='10000'){
				$NO_REK_PENDEBETAN2 = '10000'.$NO_REK_PENDEBETAN;
			}else{
				$NO_REK_PENDEBETAN2 = '20000'.$NO_REK_PENDEBETAN;
			}
		// jika sudah 15 digit maka NO_REK_PENDEBETAN langsung digunakan saja untuk pencarian data
		}else{
			$NO_REK_PENDEBETAN2 = $NO_REK_PENDEBETAN;
		}
		
		
		$submit = $this->input->post("submit");
		//print_r($submit);die;
		$encodeNO_REK_PENDEBETAN = $this->enc->fogit($NO_REK_PENDEBETAN2);
		
		if($submit == "cari"){
			//echo"cari";die;
			$data['getDataNasabah'] = $this->mbillpayment->mcari_detail_nasabah($encodeNO_REK_PENDEBETAN);
			$data['getBiller'] = $this->mbillpayment->mGetBiller();
			$this->template->load('template', 'hasil_pencarian_nasabah',$data);
		}else if($submit == "Daftar"){
			$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
			$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
			$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
			$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
			if ($this->form_validation->run() == FALSE){
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan Lengkapi semua data</div>
									
							</div>
				');
				redirect('billpayment');
			}else{
				$this->mbillpayment->msimpan_pendaftaran();
				$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-success">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Succes</h4>
										Pendaftaran Billpayment Berhasil</div>
										
								</div>
					');
				redirect('billpayment/');
			}
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru Submit</div>
									
							</div>
				');
			redirect('billpayment');
		}
		
	}
	
	public function edit_billpayment(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getBiller'] = $this->mbillpayment->mGetBiller();
		$this->template->load('template', 'edit_billpayment',$data);
	}
	
	public function proses_edit_billpayment(){
		$cari = $this->input->post('cari');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['getBiller'] = $this->mbillpayment->mGetBiller();
			$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
			//print_r($data['getDataNasabah']);die;
			
			if($data['getDataNasabah'] == NULL){
				//echo"";
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Alert</h4>
									Data Tidak Ditemukan</div>
									
							</div>
				');
				redirect('billpayment/edit_billpayment');
			}else{
				$this->template->load('template', 'proses_edit_billpayment',$data);
			}
				
			
			
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('billpayment/edit_billpayment');
		}
	}
	
	public function konfirmasi_edit_billpayment(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$ID_PELANGGAN_AWAL = $this->input->post('ID_PELANGGAN_AWAL');
		$BILLER = $this->input->post('BILLER');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$NAMA_NASABAH = $this->input->post('NAMA_NASABAH');
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		$explodeTANGGAL_DEBET = explode("/",$TANGGAL_DEBET);
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[0].$explodeTANGGAL_DEBET[1];
		$N_STSRECORD = '2';
		$S_TGLINPUT = date('Y-m-d h:i:s');
		
		$S_USERINPUT = $this->session->userdata('USER_ID');
		
		$submit = $this->input->post('submit');
		
		if($submit == "Edit"){
		
			$data = array (
				'ID_PELANGGAN' => $ID_PELANGGAN,
				'BILLER' => $BILLER,
				'NO_REK_PENDEBETAN' => $NO_REK_PENDEBETAN,
				'NAMA_NASABAH' => $NAMA_NASABAH,
				'getNewTANNGAL_DEBET' => $getNewTANNGAL_DEBET,
				
				'NO_HP_SMS_NOTIF' => $NO_HP_SMS_NOTIF,
				'N_STSRECORD' => $N_STSRECORD,
				'S_LASTUPDATEUSER' => $S_USERINPUT,
				'ID_PELANGGAN_AWAL' => $ID_PELANGGAN_AWAL,
				'D_LASTUPDATE' => $S_TGLINPUT
			);
			
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Konfirmasi</h4>
									Yakin edit data di bawah ini</div>
									
							</div>
				');
			$this->template->load('template', 'konfirmasi_edit_billpayment',$data);
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('billpayment/edit_billpayment');
		}
	}
	
	public function simpan_edit_billpayment(){
		$submit = $this->input->post('submit');
		
		if($submit == "Edit"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$this->mbillpayment->msimpan_edit_billpayment();
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Success</h4>
									Edit data berhasil</div>
									
							</div>
				');
			redirect('billpayment/edit_billpayment');
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('billpayment/edit_billpayment');
		}
	}
	
	public function hapus_billpayment(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getBiller'] = $this->mbillpayment->mGetBiller();
		$this->template->load('template', 'hapus_billpayment',$data);
	}
	
	public function proses_hapus_billpayment(){
		$cari = $this->input->post('cari');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['getBiller'] = $this->mbillpayment->mGetBiller();
			$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
			
			if($data['getDataNasabah'] == NULL){
				//echo"";
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Alert</h4>
									Data Tidak Ditemukan</div>
									
							</div>
				');
				redirect('billpayment/edit_billpayment');
			}else{
				$this->template->load('template', 'proses_hapus_billpayment',$data);
			}
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('billpayment/edit_billpayment');
		}
	}
	
	public function simpan_hapus_billpayment(){
		$submit = $this->input->post('submit');
		
		if($submit == "Hapus"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$this->mbillpayment->msimpan_hapus_billpayment();
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Success</h4>
									Hapus data berhasil</div>
									
							</div>
				');
			redirect('billpayment/hapus_billpayment');
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru hapus</div>
									
							</div>
				');
			redirect('billpayment/hapus_billpayment');
		}
	}

	
	
	
	
}

/* End of file Billpayment.php */
