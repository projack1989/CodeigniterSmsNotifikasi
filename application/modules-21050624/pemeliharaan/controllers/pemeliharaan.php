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
		$decodeS_NOREK = $this->input->post("decodeS_NOREK");
		
		// cek dulu cari data via Submit button atau tidak
		if($_POST){
			// kalo udah yakin submit via button cek lagi User mau cari data lagi berdasarkan No Rekening atau mau daftarkan berdasarkan Nomor Rekening
			// kalo mau cari lagi berdasarkan Nomor Rekening yang lain jalankan proses ini
			if($proses == "cek"){
				$ACCTNO = $this->input->post('ACCTNO');
				$encodeACCTNO = $this->enc->fogit($ACCTNO);
				//print_r($encodeACCTNO);die;
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['getDetail'] = $this->mpemeliharaan->mhasil_pencarian($encodeACCTNO);
				$data['dataHpDidaftarkan'] = $this->mpemeliharaan->mdataHpDidaftarkan($encodeACCTNO);
				$data['getDetailAll'] = $this->mpemeliharaan->getDetailAll($encodeACCTNO);
				$data['jumlahNoHP'] = $this->mpemeliharaan->mjumlahNoHP($encodeACCTNO);
				$data['getSudahDidaftarkan'] = $this->mpemeliharaan->mgetSudahDidaftarkan($encodeACCTNO);
				$data['getHpTerdaftar'] = $this->mpemeliharaan->mgetHpTerdaftar($encodeACCTNO);
				// tambahan 2015-06-22
				$data['getTransaksiTerdaftar'] = $this->mpemeliharaan->mgetTransaksiTerdaftar($encodeACCTNO);
				// end tambahan 2015-06-22
				$data['mgetPilihanTransaksi'] = $this->mmaster->mgetPilihanTransaksi();
				$data['mGetNominalTransaksi'] = $this->mmaster->mGetNominalTransaksi();				
				//print_r($data['getDetailAll']);die;	
				if($data['getDetail'] == NULL){
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Error</h4>
										Nomor Rekening Tidak Ditemukan</div>
										
								</div>
					');
					redirect('pemeliharaan/daftar_pemeliharaan');
				}else if($data['dataHpDidaftarkan'] == 2){
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Error</h4>
										Pendaftarkan tidak dapat dilanjutkan karena sudah didaftarkan 2 nomor HP pada rekening '.$ACCTNO.'</div>
										
								</div>
					');
					redirect('pemeliharaan/daftar_pemeliharaan');
				}else{
					
					$this->template->load('template', 'hasil_pencarian',$data);
				}
				
				//$this->template->load('template', 'hasil_pencarian',$data);
			// tapi klo User tekan tombol daftar maka jalankan proses di bawah ini
			}else{
				//echo"daftar";die;
				$this->mpemeliharaan->mdaftarsmsnotifikasi();
				//$this->mpemeliharaan->mSimpanHistorySMSNotifikasi();
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Succes</h4>
									SMS Notifikasi telah didaftarkan, silahkan tunggu proses approval</div>
									
							</div>
				');
				//redirect('pemeliharaan/detail_rekening/'.$decodeS_NOREK);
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
	
	public function data_pemeliharaan(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['mdata_pemeliharaan'] = $this->mpemeliharaan->mdata_pemeliharaan();
		$this->template->load('template', 'data_pemeliharaan',$data);
		//$this->load->view('dashboard',$data);
	}
	
	public function detail_rekening($decodeS_NOREK){
		$S_NOREK = $this->enc->defog($decodeS_NOREK);
		//print_r($S_NOREK);die;
		$data['S_NOREK'] = $decodeS_NOREK;
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['mdetail_rekening'] = $this->mpemeliharaan->mdetail_rekening($S_NOREK);
		$data['mgetPilihanTransaksi'] = $this->mmaster->mgetPilihanTransaksi();
		$data['mGetNominalTransaksi'] = $this->mmaster->mGetNominalTransaksi();
		//print_r($data);die;
		$this->template->load('template', 'detail_rekening',$data);
		//$this->load->view('dashboard',$data);
	}
	
	public function ubah_sms_notifikasi($decodeN_NO_HP,$decodeS_NOREK,$decodeN_ID_NASABAH_SMS){
		$N_ID_NASABAH_SMS = $this->enc->defog($decodeN_ID_NASABAH_SMS);
		$N_NO_HP = $this->enc->defog($decodeN_NO_HP);
		//print_r($decodeS_NOREK);die;
		$data['decodeS_NOREK'] = $decodeS_NOREK;
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['mgetPilihanTransaksi'] = $this->mmaster->mgetPilihanTransaksi();
		$data['mGetNominalTransaksi'] = $this->mmaster->mGetNominalTransaksi();
		$data['ubah_sms_notifikasi'] =$this->mpemeliharaan->mubah_sms_notifikasi($N_ID_NASABAH_SMS);
		$this->template->load('template', 'ubah_sms_notifikasi',$data);
	}
	
	public function simpan_perubahan_sms_notifikasi(){
		$decodeS_NOREK = $this->input->post('decodeS_NOREK');
		$N_NO_HP = $this->input->post('N_NO_HP'); 
		$defogN_NO_HP = $this->enc->defog($N_NO_HP);
		
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$this->mpemeliharaan->msimpan_perubahan_sms_notifikasi();
		$this->session->set_flashdata('message', 
			'<div class="row-fluid">
							<div class="alert alert-success">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								<h4>Succes !!!</h4>
								Berhasil Ubah Data SMS Notifikasi dengan No. Hp '.$defogN_NO_HP.' </div>
								
						</div>
			');
		redirect('pemeliharaan/detail_rekening/'.$decodeS_NOREK);
		//$this->load->view('dashboard',$data);
	}
	
	public function save_ubah_sms_notifikasi(){
		$S_NOREK = $this->input->post('S_NOREK'); 
		$decodeS_NOREK = $this->input->post('decodeS_NOREK');
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$this->mpemeliharaan->msave_ubah_sms_notifikasi();
		$this->session->set_flashdata('message', 
			'<div class="row-fluid">
							<div class="alert alert-success">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								<h4>Succes !!!</h4>
								Berhasil Ubah Data SMS Notifikasi</div>
								
						</div>
			');
		redirect('pemeliharaan/data_pemeliharaan/');
	}
	
	public function proses_hapus_sms_notifikasi($S_NOREK){
		$proses = $this->input->post("proses");
		$decodeS_NOREK = $this->input->post("decodeS_NOREK");
		
		// cek dulu cari data via Submit button atau tidak
		//if($_POST){
			// kalo udah yakin submit via button cek lagi User mau cari data lagi berdasarkan No Rekening atau mau daftarkan berdasarkan Nomor Rekening
			// kalo mau cari lagi berdasarkan Nomor Rekening yang lain jalankan proses ini
				//$S_NOREK2 = $this->input->post('ACCTNO');
				$encodeACCTNO = $this->enc->defog($S_NOREK);
				//print_r($encodeACCTNO);die;
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['getDetail'] = $this->mpemeliharaan->mgetDetail($encodeACCTNO);
				$data['getDetailAll'] = $this->mpemeliharaan->mgetDetailAll($encodeACCTNO);
				$data['getSudahDidaftarkan'] = $this->mpemeliharaan->getSudahDidaftarkan($encodeACCTNO);
				$data['getHpTerdaftar'] = $this->mpemeliharaan->getHpTerdaftar($encodeACCTNO);
				//$data['mgetPilihanTransaksi'] = $this->mmaster->mgetPilihanTransaksi();
				//$data['mGetNominalTransaksi'] = $this->mmaster->mGetNominalTransaksi();
				
				if($data['getDetail'] == NULL){
					//echo"";
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Error</h4>
										Nomor Rekening Tidak Ditemukan</div>
										
								</div>
					');
					redirect('pemeliharaan/data_pemeliharaan');
				}else{
					$this->template->load('template', 'proses_hapus_sms_notifikasi',$data);
				}
				//die;
				
				
			// tapi klo User tekan tombol daftar maka jalankan proses di bawah ini
			
		// kalo enggak lari ke sini dan kasih peringatan jangan coba-coba
		//}
	}
	
	public function hapus_sms_notifikasi(){
		//$defogN_ID_NASABAH_SMS = $this->enc->defog($decodeN_ID_NASABAH_SMS);
		//$defogN_NO_HP = $this->enc->defog($decodeN_NO_HP);
		//print_r($defogN_NO_HP);die;
		//$data['getMenu'] = $this->mmenu->mgetMenu();
		$N_NO_HP = $this->input->post("N_NO_HP");
		$data['insertinto'] = $this->mpemeliharaan->mhapus_sms_notifikasi();
		$this->session->set_flashdata('message', 
			'<div class="row-fluid">
							<div class="alert alert-success">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								<h4>Succes !!!</h4>
								Berhasil Hapus Data SMS Notifikasi</div>
								
						</div>
			');
		redirect('pemeliharaan/data_pemeliharaan');
		//redirect('pemeliharaan/daftar_pemeliharaan');
		//$this->load->view('dashboard',$data);
	}
	
	
	public function tambah_row_dinamis(){
		$this->template->load('template', 'tambah_row_dinamis',$data);
	}
	
	public function data_template_sms(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['data_template_sms'] =$this->mpemeliharaan->mdata_template_sms();
		$this->template->load('template', 'data_template_sms',$data);
	}
	
	public function detail_template_sms($S_AUXTRC){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['detail_template_sms'] =$this->mpemeliharaan->mdetail_template_sms($S_AUXTRC);
		$this->template->load('template', 'detail_template_sms',$data);
	}
	
	public function tambah_template_sms(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['jenis_notifikasi'] = $this->mpemeliharaan->mgetJenisNotifikasi();
		//$data['jenis_notifikasi'] = $this->mpemeliharaan->mgetJenisSMS();
		$this->template->load('template', 'tambah_template_sms',$data);
	}
	
	public function simpan_tambah_template_sms(){
		//$data['getMenu'] = $this->mmenu->mgetMenu();
		$this->mpemeliharaan->msimpan_tambah_template_sms();
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<h4>Succes !!!</h4>
							Tambah Template SMS Sukses</div>
							
					</div>
		');
		redirect('pemeliharaan/tambah_template_sms');
	}
	
	public function simpan_edit_template_sms(){
		$this->mpemeliharaan->msimpan_edit_template_sms();
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<h4>Succes !!!</h4>
							Berhasil Edit Template SMS</div>
							
					</div>
		');
		redirect('pemeliharaan/data_template_sms');
	}
	
	public function tambah_detail_template_sms(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['jenis_notifikasi'] = $this->mpemeliharaan->mgetJenisNotifikasi();
		$data['jenisDetailSMS'] = $this->mpemeliharaan->mjenisDetailSMS();
		$data['getAuxtrc'] = $this->mpemeliharaan->mgetAuxtrc();
		$this->template->load('template', 'tambah_detail_template_sms',$data);
	}
	
	public function simpan_tambah_detail_template_sms(){
		$this->mpemeliharaan->msimpan_tambah_detail_template_sms();
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<h4>Succes !!!</h4>
							Tambah Detail Template SMS Sukses</div>
							
					</div>
		');
		redirect('pemeliharaan/tambah_detail_template_sms');
	}
	
	public function edit_template_sms($ID_TEMPLATE_SMS){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		//$data['jenis_notifikasi'] = $this->mpemeliharaan->mgetJenisSMS();
		$data['jenis_notifikasi'] = $this->mpemeliharaan->mgetJenisNotifikasi();
		$data['getDetailTemplate'] = $this->mpemeliharaan->medit_template_sms($ID_TEMPLATE_SMS);
		$this->template->load('template', 'edit_template_sms',$data);
	}
	
	public function data_sub_template_sms(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['data_sub_template_sms'] =$this->mpemeliharaan->mdata_sub_template_sms();
		$this->template->load('template', 'data_sub_template_sms',$data);
	}
	
	public function delete_template_sms($ID_TEMPLATE_SMS){
		$this->mpemeliharaan->mdelete_template_sms($ID_TEMPLATE_SMS);
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<h4>Succes !!!</h4>
							Berhasil Delete Template SMS</div>
							
					</div>
		');
		redirect('pemeliharaan/data_template_sms');
	}
	
	public function edit_template_sub_sms($ID_TD_TEMPLATE_SMS){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['jenis_notifikasi'] = $this->mpemeliharaan->mgetJenisNotifikasi();
		$data['getDetailSubTemplate'] = $this->mpemeliharaan->medit_template_sub_sms($ID_TD_TEMPLATE_SMS);
		$data['jenisDetailSMS'] = $this->mpemeliharaan->mjenisDetailSMS();
		$this->template->load('template', 'edit_template_sub_sms',$data);
	}
	
	public function simpan_edit_sub_template_sms(){
		$this->mpemeliharaan->msimpan_edit_sub_template_sms();
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<h4>Succes !!!</h4>
							Berhasil Edit Sub Template SMS</div>
							
					</div>
		');
		redirect('pemeliharaan/data_sub_template_sms');
	}
	
	public function delete_sub_template_sms($ID_TD_TEMPLATE_SMS){
		$this->mpemeliharaan->mdelete_sub_template_sms($ID_TD_TEMPLATE_SMS);
		$this->session->set_flashdata('message', 
		'<div class="row-fluid">
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<h4>Succes !!!</h4>
							Berhasil Delete Sub Template SMS</div>
							
					</div>
		');
		redirect('pemeliharaan/data_sub_template_sms');
	}
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */