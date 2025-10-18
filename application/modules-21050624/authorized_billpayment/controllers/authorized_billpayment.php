<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Authorized_billpayment extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mauthorized_billpayment');
		$this->load->library('form_validation');;
		$this->load->library('template');
		$this->load->helper('dinamis_menu_helper');
		$this->load->library('enc');
		$this->load->library("Pdf");
		//if (!$this->input->is_cli_request()) show_error('Direct access is not allowed');
		//$this->load->model('login_model');
		// proteksi untuk cek session
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}
	
	public function index(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getStatusNasabah'] = $this->mauthorized_billpayment->mgetStatusNasabah();
		$this->template->load('template', 'pencarian_data_authorized',$data);
	}
	
	public function data_authorized(){
		$cari = $this->input->post('cari');
		$STATUS = $this->input->post('STATUS');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['data_authorized'] = $this->mauthorized_billpayment->mdata_authorized();
			if($STATUS =="1"){
				$this->template->load('template', 'data_authorized_input',$data);
			// jika 5 atau cari data Hapus
			}else{
				$this->template->load('template', 'data_authorized_hapus',$data);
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
			redirect('authorized_billpayment/authorized_billpayment');
		}
	}
	
	public function proses_authorized(){
		$simpan = $this->input->post('simpan');
		$STATUS_AUTHORIZE = $this->input->post('STATUS_AUTHORIZE');
		
		//print_r($STATUS_AUTHORIZE);die;
		if($simpan == "hapus"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			if($STATUS_AUTHORIZE == 2){
				$data['data_authorized'] = $this->mauthorized_billpayment->mproses_authorized_input();
			}else{
				$data['data_authorized'] = $this->mauthorized_billpayment->mproses_authorized_hapus();
			}
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Succes</h4>
									Authorized Berhasil</div>
									
							</div>
				');
			redirect('authorized_billpayment');
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru Authorized</div>
									
							</div>
				');
			redirect('authorized_billpayment');
		}
	}	
	
		
	public function report_inputan(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getCabang'] = $this->mauthorized_billpayment->mgetCabang();
		$this->template->load('template', 'report_inputan',$data);
	}
	
	public function load_cabang(){
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
        echo json_encode($this->mauthorized_billpayment->mload_cabang($BRANCHBSMI_IDX));
	}
	
	public function data_report_inputan(){
		$cari = $this->input->post('cari');
		
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['BRANCHBSMI_IDX'] = $BRANCHBSMI_IDX;
			$data['PERIODE_INPUTAN_AWAL'] = $PERIODE_INPUTAN_AWAL;
			$data['PERIODE_INPUTAN_AKHIR'] = $PERIODE_INPUTAN_AKHIR;
			$data['data_report_inputan'] = $this->mauthorized_billpayment->mdata_report_inputan();
	
			$this->template->load('template', 'data_report_inputan',$data);
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_inputan');
		}
	}
	
	public function download_report_inputan($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		$data['getReportInputan'] = $this->mauthorized_billpayment->mdownload_report_inputan($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR);
		$this->load->view('download_excel_report_inputan',$data);
	}
	
	public function report_cabang(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getCabang'] = $this->mauthorized_billpayment->mgetCabang();
		$this->template->load('template', 'report_cabang',$data);
	}
	
	public function load_cabang2(){
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
        echo json_encode($this->mauthorized_billpayment->mload_cabang2($BRANCHBSMI_IDX));
	}
	
	public function data_report_cabang(){
		$cari = $this->input->post('cari');
		
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['BRANCHBSMI_IDX'] = $BRANCHBSMI_IDX;
			$data['PERIODE_INPUTAN_AWAL'] = $PERIODE_INPUTAN_AWAL;
			$data['PERIODE_INPUTAN_AKHIR'] = $PERIODE_INPUTAN_AKHIR;
			$data['data_report_cabang'] = $this->mauthorized_billpayment->mdata_report_cabang();
	
			$this->template->load('template', 'data_report_cabang',$data);
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_cabang');
		}
	}
	
	public function download_report_cabang($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		$data['getReportCabang'] = $this->mauthorized_billpayment->mdownload_report_cabang($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR);
		$this->load->view('download_excel_report_cabang',$data);
	}
	
	public function report_nasabah(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getCabang'] = $this->mauthorized_billpayment->mgetCabang();
		$this->template->load('template', 'report_nasabah',$data);
	}
	
	public function data_report_nasabah(){
		$cari = $this->input->post('cari');
		
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['ID_PELANGGAN'] = $ID_PELANGGAN;
			$data['PERIODE_INPUTAN_AWAL'] = $PERIODE_INPUTAN_AWAL;
			$data['PERIODE_INPUTAN_AKHIR'] = $PERIODE_INPUTAN_AKHIR;
			$data['data_report_nasabah'] = $this->mauthorized_billpayment->mdata_report_nasabah();
			
			if($data['data_report_nasabah'] == NULL){
				//echo"";
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Alert</h4>
									Data Tidak Ditemukan</div>
									
							</div>
				');
				redirect('authorized_billpayment/report_nasabah');
			}else{
				$this->template->load('template', 'data_report_nasabah',$data);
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
			redirect('authorized_billpayment/report_nasabah');
		}
	}
	
	public function test_tcpdf(){
		$data['coba'] = "Nota Konfirmasi Autodebet";
		$this->load->view('test_tcpdf',$data);
	}
	
	public function test_tcpdf2(){
		$data['coba'] = "Nota Konfirmasi Autodebet";
		$this->load->view('test_tcpdf2',$data);
		//$this->template->load('template', 'test_tcpdf2',$data);
	}
	
	public function pdf_report_nasabah($N_IDX_KODE_APP){
		$data['data_report_nasabah'] = $this->mauthorized_billpayment->mpdf_report_nasabah($N_IDX_KODE_APP);
		$this->load->view('pdf_report_nasabah',$data);
	}
	
	public function report_gagal_debet(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getCabang'] = $this->mauthorized_billpayment->mgetCabang();
		$this->template->load('template', 'report_gagal_debet',$data);
	}
	
	public function data_gagal_debet(){
		$cari = $this->input->post('cari');
		
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['BRANCHBSMI_IDX'] = $BRANCHBSMI_IDX;
			$data['data_gagal_debet'] = $this->mauthorized_billpayment->mdata_gagal_debet();
	
			$this->template->load('template', 'data_gagal_debet',$data);
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_gagal_debet');
		}
	}
	
	public function download_report_gagal_debet($BRANCHBSMI_IDX){
		$data['getReportGagalDebet'] = $this->mauthorized_billpayment->mdownload_report_gagal_debet($BRANCHBSMI_IDX);
		$this->load->view('download_report_gagal_debet',$data);
	}
}

/* End of file Billpayment.php */
