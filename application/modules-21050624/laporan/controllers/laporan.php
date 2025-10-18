<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Laporan extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mmaster');
		$this->load->model('mlaporan');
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
	
	public function pencarian_data(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getParameterLaporan'] = $this->mlaporan->mgetParameterLaporan();
		//$data['pencarian_data'] = $this->mlaporan->mPencarian_data();
		$this->template->load('template', 'pencarian_data',$data);
	}		
	
	
	public function getDetailParamLaporan(){
		$N_ID_PARAMETER = $this->input->post('N_ID_PARAMETER');
        echo json_encode($this->mlaporan->mgetDetailParamLaporan($N_ID_PARAMETER));
	}
	
	public function hasil_pencarian(){
		$N_ID_PARAMETER = $this->input->post('N_ID_PARAMETER');
		
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$KODE_CABANG = $this->input->post('KODE_CABANG');
		$NO_REKENING = $this->input->post('NO_REKENING');
		//print_r($N_ID_PARAMETER);die;
		// Laporan Data Nasabah Terdaftar Layanan SMS Notif
		if($N_ID_PARAMETER == 1){
			$data = array(
				'N_ID_PARAMETER'=>$N_ID_PARAMETER,
				'TANGGAL_AWAL'=>$TANGGAL_AWAL,
				'TANGGAL_AKHIR'=>$TANGGAL_AKHIR,
				'KODE_CABANG'=>$KODE_CABANG,
				'NO_REKENING'=>$NO_REKENING
			);
			
			$data['laporan_data_nasabah'] = $this->mlaporan->mlaporan_data_nasabah();
			$data['getMenu'] = $this->mmenu->mgetMenu();
			
			if ($NO_REKENING == null AND $KODE_CABANG == null){
				//echo"NO_REKENING null dan KODE_CABANG Null";
				$this->template->load('template', 'laporan_data_nasabah4',$data);
			}else if($KODE_CABANG == null){
				//echo"kode cabang null";
				$this->template->load('template', 'laporan_data_nasabah1',$data);
			}else if ($NO_REKENING == null){
				//echo"NO_REKENING null";
				$this->template->load('template', 'laporan_data_nasabah2',$data);
			}else{
				//echo"NO_REKENING dan CABANG diisi";
				$this->template->load('template', 'laporan_data_nasabah3',$data);
			}
			//die;
			
			//echo"delapan";die;
		}else if($N_ID_PARAMETER == 2){
			//echo"sembilan";die;
			$N_CHILD_PARAMETER = $this->input->post('N_CHILD_PARAMETER');
			
			$data = array(
				'N_ID_PARAMETER'=>$N_ID_PARAMETER,
				'TANGGAL_AWAL'=>$TANGGAL_AWAL,
				'TANGGAL_AKHIR'=>$TANGGAL_AKHIR,
				'KODE_CABANG'=>$KODE_CABANG,
				'NO_REKENING'=>$NO_REKENING,
				'N_CHILD_PARAMETER'=>$N_CHILD_PARAMETER
			);
			
			$query = $this->db->query("select * from TD_PARAMETER_LAPORAN TMPL where N_ID_DETAIL='$N_CHILD_PARAMETER'");
			foreach ($query->result() as $row){
				$data['S_KETERANGAN'] = $row->S_KETERANGAN;
			}
			
			$data['laporan_pengiriman_sms'] = $this->mlaporan->mlaporan_pengiriman_sms();
			$data['getMenu'] = $this->mmenu->mgetMenu();
			
			if ($NO_REKENING == null AND $KODE_CABANG == null){
				//echo"NO_REKENING null dan KODE_CABANG Null";
				$this->template->load('template', 'laporan_pengiriman_sms1',$data);
			}else if($KODE_CABANG == null){
				//echo"kode cabang null";
				$this->template->load('template', 'laporan_pengiriman_sms2',$data);
			}else if ($NO_REKENING == null){
				//echo"NO_REKENING null";
				$this->template->load('template', 'laporan_pengiriman_sms3',$data);
			}else{
				//echo"NO_REKENING dan CABANG diisi";
				$this->template->load('template', 'laporan_pengiriman_sms4',$data);
			}
			//die;
			
		// Laporan History Perubahan Layanan SMS Notif
		}else if($N_ID_PARAMETER == 3){
			$data = array(
				'N_ID_PARAMETER'=>$N_ID_PARAMETER,
				'TANGGAL_AWAL'=>$TANGGAL_AWAL,
				'TANGGAL_AKHIR'=>$TANGGAL_AKHIR,
				'KODE_CABANG'=>$KODE_CABANG,
				'NO_REKENING'=>$NO_REKENING
			);
			
			$data['laporan_perubahan_data_nasabah'] = $this->mlaporan->mlaporan_perubahan_data_nasabah();
			$data['getMenu'] = $this->mmenu->mgetMenu();
			
			if ($NO_REKENING == null AND $KODE_CABANG == null){
				//echo"NO_REKENING null dan KODE_CABANG Null";
				$this->template->load('template', 'laporan_perubahan_data_nasabah1',$data);
			}else if($KODE_CABANG == null){
				//echo"kode cabang null";
				$this->template->load('template', 'laporan_perubahan_data_nasabah2',$data);
			}else if ($NO_REKENING == null){
				//echo"NO_REKENING null";
				$this->template->load('template', 'laporan_perubahan_data_nasabah3',$data);
			}else{
				//echo"NO_REKENING dan CABANG diisi";
				$this->template->load('template', 'laporan_perubahan_data_nasabah4',$data);
			}
			//die;
			//$this->template->load('template', 'laporan_perubahan_data_nasabah',$data);
			//echo"sepuluh";die;
		// Laporan Penutupan Layanan SMS Notif
		}else if($N_ID_PARAMETER == 4){
			$data = array(
				'N_ID_PARAMETER'=>$N_ID_PARAMETER,
				'TANGGAL_AWAL'=>$TANGGAL_AWAL,
				'TANGGAL_AKHIR'=>$TANGGAL_AKHIR,
				'KODE_CABANG'=>$KODE_CABANG,
				'NO_REKENING'=>$NO_REKENING
			);
			
			$data['laporan_penutupan'] = $this->mlaporan->mLaporanPenutupanSmsNotifikasi();
			$data['getMenu'] = $this->mmenu->mgetMenu();
			
			if ($NO_REKENING == null AND $KODE_CABANG == null){
				//echo"NO_REKENING null dan KODE_CABANG Null";
				$this->template->load('template', 'laporan_penutupan_sms_notifikasi1',$data);
			}else if($KODE_CABANG == null){
				//echo"kode cabang null";
				$this->template->load('template', 'laporan_penutupan_sms_notifikasi2',$data);
			}else if ($NO_REKENING == null){
				//echo"NO_REKENING null";
				$this->template->load('template', 'laporan_penutupan_sms_notifikasi3',$data);
			}else{
				//echo"NO_REKENING dan CABANG diisi";
				$this->template->load('template', 'laporan_penutupan_sms_notifikasi4',$data);
			}
		}
		//if($PARAMETER_LAPORAN == 12)
		else{
			$data = array(
				'N_ID_PARAMETER'=>$N_ID_PARAMETER,
				'TANGGAL_AWAL'=>$TANGGAL_AWAL,
				'TANGGAL_AKHIR'=>$TANGGAL_AKHIR,
				'KODE_CABANG'=>$KODE_CABANG,
				'NO_REKENING'=>$NO_REKENING
			);
			
			$data['laporan_koreksi'] = $this->mlaporan->mlaporan_koreksi();
			$data['getMenu'] = $this->mmenu->mgetMenu();
			
			if ($NO_REKENING == null AND $KODE_CABANG == null){
				//echo"NO_REKENING null dan KODE_CABANG Null";
				$this->template->load('template', 'laporan_koreksi1',$data);
			}else if($KODE_CABANG == null){
				//echo"kode cabang null";
				$this->template->load('template', 'laporan_koreksi2',$data);
			}else if ($NO_REKENING == null){
				//echo"NO_REKENING null";
				$this->template->load('template', 'laporan_koreksi3',$data);
			}else{
				//echo"NO_REKENING dan CABANG diisi";
				$this->template->load('template', 'laporan_koreksi4',$data);
			}
			
			//$this->template->load('template', 'laporan_koreksi',$data);
		}
	}		
	
	
	public function excel_laporan_data_nasabah1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING){
		$data['laporan_data_nasabah'] = $this->mlaporan->mexcel_laporan_data_nasabah1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING);
		$this->load->view('excel/excel_laporan_data_nasabah',$data);
	}
	
	public function excel_laporan_data_nasabah2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG){
		$data['laporan_data_nasabah'] = $this->mlaporan->mexcel_laporan_data_nasabah2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG);
		$this->load->view('excel/excel_laporan_data_nasabah',$data);
	}
	
	public function excel_laporan_data_nasabah3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING){
		$data['laporan_data_nasabah'] = $this->mlaporan->mexcel_laporan_data_nasabah3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING);
		$this->load->view('excel/excel_laporan_data_nasabah',$data);
	}
	
	public function excel_laporan_data_nasabah4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR){
		$data['laporan_data_nasabah'] = $this->mlaporan->mexcel_laporan_data_nasabah4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR);
		$this->load->view('excel/excel_laporan_data_nasabah',$data);
	}
	
	public function excel_laporan_pengiriman_sms1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER){
		$data['laporan_pengiriman_sms'] = $this->mlaporan->mexcel_laporan_pengiriman_sms1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER);
		$this->load->view('excel/excel_laporan_pengiriman_sms',$data);
	}
	
	public function excel_laporan_pengiriman_sms2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER,$NO_REKENING){
		$data['laporan_pengiriman_sms'] = $this->mlaporan->mexcel_laporan_pengiriman_sms2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER,$NO_REKENING);
		$this->load->view('excel/excel_laporan_pengiriman_sms',$data);
	}
	
	public function excel_laporan_pengiriman_sms3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER,$KODE_CABANG){
		$data['laporan_pengiriman_sms'] = $this->mlaporan->mexcel_laporan_pengiriman_sms3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER,$KODE_CABANG);
		$this->load->view('excel/excel_laporan_pengiriman_sms',$data);
	}
	
	public function excel_laporan_pengiriman_sms4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER,$KODE_CABANG,$NO_REKENING){
		$data['laporan_pengiriman_sms'] = $this->mlaporan->mexcel_laporan_pengiriman_sms4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER,$KODE_CABANG,$NO_REKENING);
		$this->load->view('excel/excel_laporan_pengiriman_sms',$data);
	}
	
	public function excel_laporan_perubahan_data_nasabah1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR){
		$data['laporan_perubahan_data_nasabah'] = $this->mlaporan->mexcel_laporan_perubahan_data_nasabah1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR);
		$this->load->view('excel/excel_laporan_perubahan_data_nasabah',$data);
	}
	
	public function excel_laporan_perubahan_data_nasabah2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING){
		$data['laporan_perubahan_data_nasabah'] = $this->mlaporan->mexcel_laporan_perubahan_data_nasabah2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING);
		$this->load->view('excel/excel_laporan_perubahan_data_nasabah',$data);
	}
	
	public function excel_laporan_perubahan_data_nasabah3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG){
		$data['laporan_perubahan_data_nasabah'] = $this->mlaporan->mexcel_laporan_perubahan_data_nasabah3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG);
		$this->load->view('excel/excel_laporan_perubahan_data_nasabah',$data);
	}
	
	public function excel_laporan_perubahan_data_nasabah4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING){
		$data['laporan_perubahan_data_nasabah'] = $this->mlaporan->mexcel_laporan_perubahan_data_nasabah4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING);
		$this->load->view('excel/excel_laporan_perubahan_data_nasabah',$data);
	}
	
	public function excel_laporan_penutupan_sms_notifikasi1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR){
		$data['laporan_penutupan'] = $this->mlaporan->mexcel_laporan_penutupan_sms_notifikasi1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR);
		$this->load->view('excel/excel_laporan_penutupan_sms_notifikasi',$data);
	}
	
	public function excel_laporan_penutupan_sms_notifikasi2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING){
		$data['laporan_penutupan'] = $this->mlaporan->mexcel_laporan_penutupan_sms_notifikasi2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING);
		$this->load->view('excel/excel_laporan_penutupan_sms_notifikasi',$data);
	}
	
	public function excel_laporan_penutupan_sms_notifikasi3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG){
		$data['laporan_penutupan'] = $this->mlaporan->mexcel_laporan_penutupan_sms_notifikasi3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG);
		$this->load->view('excel/excel_laporan_penutupan_sms_notifikasi',$data);
	}
	
	public function excel_laporan_penutupan_sms_notifikasi4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING){
		$data['laporan_penutupan'] = $this->mlaporan->mexcel_laporan_penutupan_sms_notifikasi4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING);
		$this->load->view('excel/excel_laporan_penutupan_sms_notifikasi',$data);
	}
	
	public function excel_laporan_koreksi1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR){
		$data['laporan_koreksi'] = $this->mlaporan->mexcel_laporan_koreksi1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR);
		$this->load->view('excel/excel_laporan_koreksi',$data);
	}
	
	public function excel_laporan_koreksi2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING){
		$data['laporan_koreksi'] = $this->mlaporan->mexcel_laporan_koreksi2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING);
		$this->load->view('excel/excel_laporan_koreksi',$data);
	}
	
	public function excel_laporan_koreksi3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG){
		$data['laporan_koreksi'] = $this->mlaporan->mexcel_laporan_koreksi3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG);
		$this->load->view('excel/excel_laporan_koreksi',$data);
	}
	
	public function excel_laporan_koreksi4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING){
		$data['laporan_koreksi'] = $this->mlaporan->mexcel_laporan_koreksi4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING);
		$this->load->view('excel/excel_laporan_koreksi',$data);
	}
	
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */